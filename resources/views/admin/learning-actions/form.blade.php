@extends('admin.layouts.app')

@section('title', ($learningAction->exists ? 'تعديل إجراء تعليمي' : 'إضافة إجراء تعليمي').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page learning-actions-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.learning-actions.index') }}">الإجراءات التعليمية</a> <span aria-hidden="true">/</span> {{ $learningAction->exists ? 'تعديل إجراء' : 'إضافة إجراء' }}</p>
            <h1>{{ $learningAction->exists ? 'تعديل الإجراء التعليمي' : 'إضافة إجراء تعليمي جديد' }}</h1>
            <p class="page-description">أدخل عنوان الإجراء ووصفه، واختر البرنامج الخاص بموضوعه.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.learning-actions.index') }}">العودة للإجراءات</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if ($programs->isEmpty())
        <div class="program-alert program-alert-error" role="alert">
            لا يمكن حفظ إجراء تعليمي قبل إنشاء برنامج.
            <a href="{{ route('admin.programs.create') }}">إضافة برنامج جديد</a>
        </div>
    @endif

    <form class="panel program-form" method="POST" action="{{ $learningAction->exists ? route('admin.learning-actions.update', $learningAction) : route('admin.learning-actions.store') }}">
        @csrf
        @if ($learningAction->exists)
            @method('PUT')
        @endif

        <div class="program-form-grid">
            <div class="program-field">
                <label for="title">العنوان <span aria-hidden="true">*</span></label>
                <input id="title" name="title" type="text" maxlength="150" value="{{ old('title', $learningAction->title) }}" required>
                @error('title')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="program_id">الموضوع (البرنامج) <span aria-hidden="true">*</span></label>
                <select id="program_id" name="program_id" required @disabled($programs->isEmpty())>
                    <option value="">اختر البرنامج</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}" @selected((string) old('program_id', $learningAction->program_id) === (string) $program->id)>{{ $program->name }} — {{ $program->tag }}</option>
                    @endforeach
                </select>
                @error('program_id')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="description">الوصف <span aria-hidden="true">*</span></label>
                <textarea id="description" name="description" rows="6" maxlength="10000" required>{{ old('description', $learningAction->description) }}</textarea>
                @error('description')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.learning-actions.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit">{{ $learningAction->exists ? 'حفظ التعديلات' : 'إضافة الإجراء' }}</button>
        </div>
    </form>
</div>
@endsection
