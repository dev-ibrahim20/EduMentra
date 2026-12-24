@extends('admin.layouts.app')

@section('title', ($learningAction->exists ? 'تعديل إجراء تعليمي' : 'إضافة إجراء تعليمي').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page learning-actions-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.learning-actions.index') }}">الإجراءات التعليمية</a> <span aria-hidden="true">/</span> {{ $learningAction->exists ? 'تعديل إجراء' : 'إضافة إجراء' }}</p>
            <h1>{{ $learningAction->exists ? 'تعديل الإجراء التعليمي' : 'إضافة إجراء تعليمي جديد' }}</h1>
            <p class="page-description">اختر البرنامج الخاص بالموضوع، ثم أضف عنوانًا أو أكثر، ولكل عنوان وصفه الخاص.</p>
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
            <div class="program-field program-field-full">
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
                <div class="program-feature-heading">
                    <div><label>العناوين والأوصاف <span aria-hidden="true">*</span></label><small>كل عنوان له وصف خاص به ويظهر تحته. الإنجليزية مطلوبة، والعربية والصينية اختيارية: أي حقل فارغ يظهر مكانه النص الإنجليزي في الموقع. بحد أقصى 20 عنوانًا.</small></div>
                    <button class="program-button program-button-secondary" type="button" data-learning-action-item-add>إضافة عنوان ووصف</button>
                </div>
                <div class="learning-action-item-list" data-learning-action-item-list>
                    @foreach (old('items') ?: ($learningAction->items ?: [[]]) as $itemIndex => $item)
                        @include('admin.learning-actions.item-fields', ['itemIndex' => $itemIndex, 'item' => $item])
                    @endforeach
                </div>
                <template data-learning-action-item-template>
                    @include('admin.learning-actions.item-fields', ['itemIndex' => '__INDEX__', 'item' => []])
                </template>
                @error('items')<span class="program-field-error">{{ $message }}</span>@enderror
                @foreach ($errors->get('items.*') as $itemErrors)
                    @foreach ($itemErrors as $error)<span class="program-field-error">{{ $error }}</span>@endforeach
                @endforeach
            </div>
        </div>

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.learning-actions.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit">{{ $learningAction->exists ? 'حفظ التعديلات' : 'إضافة الإجراء' }}</button>
        </div>
    </form>
</div>
@endsection
