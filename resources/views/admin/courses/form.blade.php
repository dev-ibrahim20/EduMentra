@extends('admin.layouts.app')

@section('title', ($programDetail->exists ? 'تعديل كورس' : 'إضافة كورس').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.courses.index') }}">الكورسات</a> <span aria-hidden="true">/</span> {{ $programDetail->exists ? 'تعديل كورس' : 'إضافة كورس' }}</p>
            <h1>{{ $programDetail->exists ? 'تعديل بيانات الكورس' : 'إضافة كورس جديد' }}</h1>
            <p class="page-description">اختر البرنامج التابع له الكورس، ثم أدخل تفاصيله ومميزاته.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.courses.index') }}">العودة للكورسات</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if ($programs->isEmpty())
        <div class="program-alert program-alert-error" role="alert">
            لا يمكن إضافة كورس قبل إنشاء برنامج.
            <a href="{{ route('admin.programs.create') }}">إضافة برنامج جديد</a>
        </div>
    @endif

    <form class="panel program-form" method="POST" action="{{ $programDetail->exists ? route('admin.courses.update', $programDetail) : route('admin.courses.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($programDetail->exists)
            @method('PUT')
        @endif

        <div class="program-form-grid">
            <div class="program-field program-field-full">
                <label for="program_id">البرنامج التابع له الكورس <span aria-hidden="true">*</span></label>
                <select id="program_id" name="program_id" required @disabled($programs->isEmpty()) aria-describedby="program-id-hint program-id-error">
                    <option value="">اختر البرنامج</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}" @selected((string) old('program_id', $selectedProgramId) === (string) $program->id)>{{ $program->name }} — {{ $program->tag }}</option>
                    @endforeach
                </select>
                <small id="program-id-hint">اسم البرنامج ووصفه وتصنيفه وصورته مشتركة، وتُدار من صفحة البرامج.</small>
                @error('program_id')<span class="program-field-error" id="program-id-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="course_name">اسم الكورس</label>
                <input id="course_name" name="course_name" type="text" maxlength="150" value="{{ old('course_name', $programDetail->course_name) }}" placeholder="مثال: أساسيات تصميم واجهات المستخدم" aria-describedby="course-name-hint">
                <small id="course-name-hint">اختياري. لو تركته فارغًا سيظهر اسم البرنامج مكانه.</small>
                @error('course_name')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="picture">صورة الكورس</label>
                <input id="picture" name="picture" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" aria-describedby="picture-hint" data-program-picture>
                <small id="picture-hint">اختيارية. لو تركتها فارغة ستظهر صورة البرنامج مكانها. JPG أو PNG أو WEBP، وبحجم لا يتجاوز 4 ميجابايت.</small>
                @error('picture')<span class="program-field-error">{{ $message }}</span>@enderror
                <div class="program-picture-preview-wrap">
                    <img class="program-picture-preview" src="{{ $programDetail->picture ? $programDetail->pictureUrl() : '' }}" alt="صورة الكورس" @if (! $programDetail->picture) hidden @endif>
                </div>
            </div>
            <div class="program-field">
                <label for="programming_duration">مدة الكورس <span aria-hidden="true">*</span></label>
                <input id="programming_duration" name="programming_duration" type="number" min="0.01" max="999999.99" step="0.01" value="{{ old('programming_duration', $programDetail->programming_duration) }}" placeholder="مثال: 6" required>
                @error('programming_duration')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="duration_unit">وحدة المدة <span aria-hidden="true">*</span></label>
                <select id="duration_unit" name="duration_unit" required>
                    <option value="">اختر الوحدة</option>
                    <option value="hours" @selected(old('duration_unit', $programDetail->duration_unit) === 'hours')>ساعات</option>
                    <option value="days" @selected(old('duration_unit', $programDetail->duration_unit) === 'days')>أيام</option>
                    <option value="months" @selected(old('duration_unit', $programDetail->duration_unit) === 'months')>شهور</option>
                </select>
                @error('duration_unit')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="number_of_levels">عدد المستويات <span aria-hidden="true">*</span></label>
                <input id="number_of_levels" name="number_of_levels" type="number" min="1" max="65535" step="1" value="{{ old('number_of_levels', $programDetail->number_of_levels) }}" required>
                @error('number_of_levels')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="course_instructor">اسم المدرب <span aria-hidden="true">*</span></label>
                <input id="course_instructor" name="course_instructor" type="text" maxlength="150" value="{{ old('course_instructor', $programDetail->course_instructor) }}" required>
                <small>الاسم محفوظ كنص مؤقتًا لحين إنشاء جدول المدربين.</small>
                @error('course_instructor')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="course_price">سعر الكورس <span aria-hidden="true">*</span></label>
                <input id="course_price" name="course_price" type="number" min="0" max="99999999.99" step="0.01" value="{{ old('course_price', $programDetail->course_price) }}" required>
                @error('course_price')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="second_description">الوصف التفصيلي للكورس <span aria-hidden="true">*</span></label>
                <textarea id="second_description" name="second_description" rows="6" maxlength="20000" required>{{ old('second_description', $programDetail->second_description) }}</textarea>
                @error('second_description')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <div class="program-feature-heading">
                    <div><label>مميزات الكورس <span aria-hidden="true">*</span></label><small>أضف المميزات واحدة تلو الأخرى، بحد أقصى 30 ميزة.</small></div>
                    <button class="program-button program-button-secondary" type="button" data-program-feature-add>إضافة ميزة</button>
                </div>
                <div class="program-feature-list" data-program-feature-list>
                    @foreach (old('features', $programDetail->features ?: ['']) as $feature)
                        <div class="program-feature-row">
                            <input type="text" name="features[]" value="{{ $feature }}" maxlength="255" placeholder="اكتب ميزة للكورس" aria-label="ميزة للكورس" required>
                            <button class="program-feature-remove" type="button" aria-label="حذف الميزة">حذف</button>
                        </div>
                    @endforeach
                </div>
                @error('features')<span class="program-field-error">{{ $message }}</span>@enderror
                @foreach ($errors->get('features.*') as $featureErrors)
                    @foreach ($featureErrors as $error)<span class="program-field-error">{{ $error }}</span>@endforeach
                @endforeach
            </div>
        </div>

        @include('admin.partials.translation-fields', ['model' => $programDetail, 'fields' => [
            ['name' => 'course_name', 'label' => 'اسم الكورس', 'max' => 150],
            ['name' => 'course_instructor', 'label' => 'اسم المدرب', 'max' => 150],
            ['name' => 'second_description', 'label' => 'الوصف التفصيلي', 'type' => 'textarea', 'max' => 20000, 'rows' => 6],
            ['name' => 'features', 'label' => 'مميزات الكورس', 'type' => 'list', 'max' => 255, 'itemLabel' => 'الميزة', 'addLabel' => 'إضافة ميزة'],
        ]])

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.courses.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit" @disabled($programs->isEmpty())>{{ $programDetail->exists ? 'حفظ التعديلات' : 'إضافة الكورس' }}</button>
        </div>
    </form>
</div>

@include('admin.partials.picture-preview-script')
@endsection
