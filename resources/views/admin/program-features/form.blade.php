@extends('admin.layouts.app')

@section('title', ($programFeature->exists ? 'تعديل ميزة' : 'إضافة ميزة').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.program-features.index') }}">مميزات البرامج</a> <span aria-hidden="true">/</span> {{ $programFeature->exists ? 'تعديل ميزة' : 'إضافة ميزة' }}</p>
            <h1>{{ $programFeature->exists ? 'تعديل بيانات الميزة' : 'إضافة ميزة جديدة' }}</h1>
            <p class="page-description">اختر البرنامج، ثم أدخل ترقيم الميزة واسمها ووصفها وصورتها.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.program-features.index') }}">العودة للمميزات</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if ($programs->isEmpty())
        <div class="program-alert program-alert-error" role="alert">
            لا يمكن إضافة ميزة قبل إنشاء برنامج.
            <a href="{{ route('admin.programs.create') }}">إضافة برنامج جديد</a>
        </div>
    @endif

    <form class="panel program-form" method="POST" enctype="multipart/form-data" action="{{ $programFeature->exists ? route('admin.program-features.update', $programFeature) : route('admin.program-features.store') }}">
        @csrf
        @if ($programFeature->exists)
            @method('PUT')
        @endif

        <div class="program-form-grid">
            <div class="program-field">
                <label for="program_id">البرنامج التابعة له الميزة <span aria-hidden="true">*</span></label>
                <select id="program_id" name="program_id" required @disabled($programs->isEmpty())>
                    <option value="">اختر البرنامج</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}" data-next-number="{{ $program->features_max_number + 1 }}" @selected((string) old('program_id', $selectedProgramId) === (string) $program->id)>{{ $program->name }} — {{ $program->tag }}</option>
                    @endforeach
                </select>
                @error('program_id')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="number">الترقيم <span aria-hidden="true">*</span></label>
                <input id="number" name="number" type="number" min="1" max="999" step="1" value="{{ old('number', $programFeature->number) }}" placeholder="مثال: 1" required>
                <small>ترتيب ظهور الميزة داخل البرنامج، ولا يتكرر في نفس البرنامج.</small>
                @error('number')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="name">اسم الميزة <span aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $programFeature->name) }}" required>
                @error('name')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="description">وصف الميزة <span aria-hidden="true">*</span></label>
                <textarea id="description" name="description" rows="5" maxlength="5000" required>{{ old('description', $programFeature->description) }}</textarea>
                @error('description')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="picture">صورة الميزة @if (! $programFeature->exists)<span aria-hidden="true">*</span>@endif</label>
                <input id="picture" name="picture" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @required(! $programFeature->exists) data-program-picture>
                <small>JPG أو PNG أو WEBP، وبحجم لا يتجاوز 4 ميجابايت.</small>
                @error('picture')<span class="program-field-error">{{ $message }}</span>@enderror
                <div class="program-picture-preview-wrap">
                    <img class="program-picture-preview" src="{{ $programFeature->pictureUrl() }}" alt="صورة الميزة" @if ($programFeature->pictureUrl() === null) hidden @endif>
                </div>
            </div>
        </div>

        @include('admin.partials.translation-fields', ['model' => $programFeature, 'fields' => [
            ['name' => 'name', 'label' => 'اسم الميزة', 'max' => 150],
            ['name' => 'description', 'label' => 'وصف الميزة', 'type' => 'textarea', 'max' => 5000],
        ]])

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.program-features.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit" @disabled($programs->isEmpty())>{{ $programFeature->exists ? 'حفظ التعديلات' : 'إضافة الميزة' }}</button>
        </div>
    </form>
</div>

@include('admin.partials.picture-preview-script')
@if (! $programFeature->exists)
    <script>
        {
            const program = document.getElementById('program_id');
            const number = document.getElementById('number');
            let suggestedNumber = '';

            const suggestNextNumber = () => {
                if (number.value === suggestedNumber) {
                    suggestedNumber = program.selectedOptions[0]?.dataset.nextNumber ?? '';
                    number.value = suggestedNumber;
                }
            };

            program.addEventListener('change', suggestNextNumber);
            suggestNextNumber();
        }
    </script>
@endif
@endsection
