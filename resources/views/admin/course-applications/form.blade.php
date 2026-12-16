@extends('admin.layouts.app')

@section('title', ($courseApplication->exists ? 'تعديل طلب تقديم' : 'إضافة طلب تقديم').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page course-applications-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.course-applications.index') }}">طلبات الكورسات</a> <span aria-hidden="true">/</span> {{ $courseApplication->exists ? 'تعديل طلب' : 'إضافة طلب' }}</p>
            <h1>{{ $courseApplication->exists ? 'تعديل بيانات المتقدم' : 'إضافة طلب تقديم جديد' }}</h1>
            <p class="page-description">أدخل بيانات المتقدم واختر الكورس ومستوى التعلم المناسب.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.course-applications.index') }}">العودة للطلبات</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if ($courses->isEmpty())
        <div class="program-alert program-alert-error" role="alert">
            لا يمكن إضافة طلب تقديم قبل إنشاء كورس.
            <a href="{{ route('admin.courses.create') }}">إضافة كورس جديد</a>
        </div>
    @endif

    <form class="panel program-form" method="POST" action="{{ $courseApplication->exists ? route('admin.course-applications.update', $courseApplication) : route('admin.course-applications.store') }}">
        @csrf
        @if ($courseApplication->exists)
            @method('PUT')
        @endif

        <div class="program-form-grid">
            <div class="program-field program-field-full">
                <label for="required_course_id">الكورس المطلوب <span aria-hidden="true">*</span></label>
                <select id="required_course_id" name="required_course_id" required @disabled($courses->isEmpty())>
                    <option value="">اختر الكورس</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) old('required_course_id', $courseApplication->required_course_id) === (string) $course->id)>
                            {{ $course->program->name }} — {{ $course->course_instructor }}
                        </option>
                    @endforeach
                </select>
                @error('required_course_id')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="name">الاسم <span aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $courseApplication->name) }}" autocomplete="name" required>
                @error('name')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="gender">النوع <span aria-hidden="true">*</span></label>
                <select id="gender" name="gender" required>
                    <option value="">اختر النوع</option>
                    <option value="male" @selected(old('gender', $courseApplication->gender) === 'male')>ذكر</option>
                    <option value="female" @selected(old('gender', $courseApplication->gender) === 'female')>أنثى</option>
                </select>
                @error('gender')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="whatsapp_number">رقم واتساب <span aria-hidden="true">*</span></label>
                <input id="whatsapp_number" name="whatsapp_number" type="tel" inputmode="tel" maxlength="16" value="{{ old('whatsapp_number', $courseApplication->whatsapp_number) }}" placeholder="+201234567890" dir="ltr" required>
                <small>أدخل الرقم مع مفتاح الدولة.</small>
                @error('whatsapp_number')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="nationality">الجنسية <span aria-hidden="true">*</span></label>
                <input id="nationality" name="nationality" type="text" maxlength="100" value="{{ old('nationality', $courseApplication->nationality) }}" autocomplete="country-name" required>
                @error('nationality')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="city">المدينة <span aria-hidden="true">*</span></label>
                <input id="city" name="city" type="text" maxlength="100" value="{{ old('city', $courseApplication->city) }}" autocomplete="address-level2" required>
                @error('city')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="age">العمر <span aria-hidden="true">*</span></label>
                <input id="age" name="age" type="number" min="1" max="120" step="1" value="{{ old('age', $courseApplication->age) }}" required>
                @error('age')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="learning_mode">نمط التعلم <span aria-hidden="true">*</span></label>
                <select id="learning_mode" name="learning_mode" required>
                    <option value="">اختر نمط التعلم</option>
                    <option value="online" @selected(old('learning_mode', $courseApplication->learning_mode) === 'online')>أونلاين</option>
                    <option value="in_person" @selected(old('learning_mode', $courseApplication->learning_mode) === 'in_person')>حضوري</option>
                    <option value="hybrid" @selected(old('learning_mode', $courseApplication->learning_mode) === 'hybrid')>هجين</option>
                </select>
                @error('learning_mode')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="current_level">المستوى الحالي <span aria-hidden="true">*</span></label>
                <select id="current_level" name="current_level" required>
                    <option value="">اختر المستوى</option>
                    <option value="beginner" @selected(old('current_level', $courseApplication->current_level) === 'beginner')>مبتدئ</option>
                    <option value="intermediate" @selected(old('current_level', $courseApplication->current_level) === 'intermediate')>متوسط</option>
                    <option value="advanced" @selected(old('current_level', $courseApplication->current_level) === 'advanced')>متقدم</option>
                </select>
                @error('current_level')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="language_communication">لغة التواصل <span aria-hidden="true">*</span></label>
                <select id="language_communication" name="language_communication" required>
                    <option value="">اختر لغة التواصل</option>
                    <option value="ar" @selected(old('language_communication', $courseApplication->language_communication) === 'ar')>العربية</option>
                    <option value="en" @selected(old('language_communication', $courseApplication->language_communication) === 'en')>الإنجليزية</option>
                    <option value="both" @selected(old('language_communication', $courseApplication->language_communication) === 'both')>العربية والإنجليزية</option>
                    <option value="other" @selected(old('language_communication', $courseApplication->language_communication) === 'other')>أخرى</option>
                </select>
                @error('language_communication')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="message_note">الرسالة أو الملاحظات</label>
                <textarea id="message_note" name="message_note" rows="5" maxlength="5000">{{ old('message_note', $courseApplication->message_note) }}</textarea>
                <small>حقل اختياري لإضافة أي تفاصيل أخرى من المتقدم.</small>
                @error('message_note')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.course-applications.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit" @disabled($courses->isEmpty())>{{ $courseApplication->exists ? 'حفظ التعديلات' : 'إضافة الطلب' }}</button>
        </div>
    </form>
</div>
@endsection
