@extends('admin.layouts.app')

@section('title', ($learningAction->exists ? 'تعديل إجراء تعليمي' : 'إضافة إجراء تعليمي').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page learning-actions-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.learning-actions.index') }}">الإجراءات التعليمية</a> <span aria-hidden="true">/</span> {{ $learningAction->exists ? 'تعديل إجراء' : 'إضافة إجراء' }}</p>
            <h1>{{ $learningAction->exists ? 'تعديل الإجراء التعليمي' : 'إضافة إجراء تعليمي جديد' }}</h1>
            <p class="page-description">أدخل بيانات الإجراء وأرفق صورتين بالضبط.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.learning-actions.index') }}">العودة للإجراءات</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form class="panel program-form" method="POST" enctype="multipart/form-data" action="{{ $learningAction->exists ? route('admin.learning-actions.update', $learningAction) : route('admin.learning-actions.store') }}">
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
                <label for="topic">الموضوع <span aria-hidden="true">*</span></label>
                <input id="topic" name="topic" type="text" maxlength="150" value="{{ old('topic', $learningAction->topic) }}" required>
                @error('topic')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="description">الوصف <span aria-hidden="true">*</span></label>
                <textarea id="description" name="description" rows="6" maxlength="10000" required>{{ old('description', $learningAction->description) }}</textarea>
                @error('description')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="picture">الصورتان @if (! $learningAction->exists)<span aria-hidden="true">*</span>@endif</label>
                <input id="picture" name="picture[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple @required(! $learningAction->exists)>
                <small>
                    @if ($learningAction->exists)
                        اتركه فارغًا للاحتفاظ بالصورتين الحاليتين، أو اختر صورتين جديدتين لاستبدالهما.
                    @else
                        اختر صورتين بالضبط. الصيغ المقبولة JPG أو PNG أو WEBP، وبحجم لا يتجاوز 4 ميجابايت للصورة.
                    @endif
                </small>
                @error('picture')<span class="program-field-error">{{ $message }}</span>@enderror
                @error('picture.*')<span class="program-field-error">{{ $message }}</span>@enderror
                @if ($learningAction->exists)
                    <div class="learning-action-preview-grid" aria-label="الصورتان الحاليتان">
                        @foreach ($learningAction->picture as $picture)
                            <img src="{{ asset('storage/'.$picture) }}" alt="صورة الإجراء التعليمي الحالية">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.learning-actions.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit">{{ $learningAction->exists ? 'حفظ التعديلات' : 'إضافة الإجراء' }}</button>
        </div>
    </form>
</div>
@endsection
