@extends('admin.layouts.app')

@section('title', ($program->exists ? 'تعديل برنامج' : 'إضافة برنامج').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.programs.index') }}">البرامج والكورسات</a> <span aria-hidden="true">/</span> {{ $program->exists ? 'تعديل البرنامج' : 'إضافة برنامج' }}</p>
            <h1>{{ $program->exists ? 'تعديل البرنامج' : 'إضافة برنامج جديد' }}</h1>
            <p class="page-description">الاسم والوصف والتصنيف والصورة مشتركة بين الكورسات التابعة لهذا البرنامج.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.programs.index') }}">العودة للبرامج</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form class="panel program-form" method="POST" enctype="multipart/form-data" action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}">
        @csrf
        @if ($program->exists)
            @method('PUT')
        @endif

        <div class="program-form-grid">
            <div class="program-field">
                <label for="name">اسم البرنامج <span aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $program->name) }}" maxlength="150" required>
                @error('name')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="tag">التصنيف <span aria-hidden="true">*</span></label>
                <input id="tag" name="tag" type="text" value="{{ old('tag', $program->tag) }}" maxlength="80" placeholder="مثال: برمجة، تصميم" required>
                @error('tag')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="description">وصف البرنامج <span aria-hidden="true">*</span></label>
                <textarea id="description" name="description" rows="5" maxlength="10000" required>{{ old('description', $program->description) }}</textarea>
                <small>هذا الوصف مشترك بين كل الكورسات التابعة للبرنامج.</small>
                @error('description')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="picture">صورة البرنامج @if (! $program->exists)<span aria-hidden="true">*</span>@endif</label>
                <input id="picture" name="picture" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @required(! $program->exists) data-program-picture-input>
                <small>JPG أو PNG أو WEBP، وبحجم لا يتجاوز 4 ميجابايت.</small>
                @error('picture')<span class="program-field-error">{{ $message }}</span>@enderror
                <div class="program-picture-preview-wrap">
                    @if ($program->picture)
                        <img class="program-picture-preview" src="{{ url('storage/'.$program->picture) }}" alt="صورة البرنامج الحالية" data-program-picture-preview>
                    @else
                        <img class="program-picture-preview" src="" alt="معاينة صورة البرنامج" data-program-picture-preview hidden>
                    @endif
                </div>
            </div>
        </div>

        @include('admin.partials.translation-fields', ['model' => $program, 'fields' => [
            ['name' => 'name', 'label' => 'اسم البرنامج', 'max' => 150],
            ['name' => 'tag', 'label' => 'التصنيف', 'max' => 80],
            ['name' => 'description', 'label' => 'وصف البرنامج', 'type' => 'textarea', 'max' => 10000],
        ]])

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.programs.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit">{{ $program->exists ? 'حفظ التعديلات' : 'إضافة البرنامج' }}</button>
        </div>
    </form>
</div>
@endsection
