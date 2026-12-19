@extends('admin.layouts.app')

@section('title', ($instructor->exists ? 'تعديل مدرب' : 'إضافة مدرب').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page instructors-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.instructors.index') }}">المدربون</a> <span aria-hidden="true">/</span> {{ $instructor->exists ? 'تعديل مدرب' : 'إضافة مدرب' }}</p>
            <h1>{{ $instructor->exists ? 'تعديل بيانات المدرب' : 'إضافة مدرب جديد' }}</h1>
            <p class="page-description">أدخل بيانات المدرب وأضف صورة شخصية ولغات ومجالات تركيز.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.instructors.index') }}">العودة للمدربين</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form class="panel program-form" method="POST" enctype="multipart/form-data" action="{{ $instructor->exists ? route('admin.instructors.update', $instructor) : route('admin.instructors.store') }}">
        @csrf
        @if ($instructor->exists)
            @method('PUT')
        @endif

        <div class="program-form-grid">
            <div class="program-field">
                <label for="name">اسم المدرب <span aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $instructor->name) }}" autocomplete="name" required>
                @error('name')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="title_job">المسمى الوظيفي <span aria-hidden="true">*</span></label>
                <input id="title_job" name="title_job" type="text" maxlength="150" value="{{ old('title_job', $instructor->title_job) }}" required>
                @error('title_job')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="specialization">التخصص <span aria-hidden="true">*</span></label>
                <input id="specialization" name="specialization" type="text" maxlength="150" value="{{ old('specialization', $instructor->specialization) }}" required>
                @error('specialization')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="teacher_format">نمط التدريس <span aria-hidden="true">*</span></label>
                <select id="teacher_format" name="teacher_format" required>
                    <option value="">اختر نمط التدريس</option>
                    <option value="online" @selected(old('teacher_format', $instructor->teacher_format) === 'online')>أونلاين</option>
                    <option value="in_person" @selected(old('teacher_format', $instructor->teacher_format) === 'in_person')>حضوري</option>
                    <option value="hybrid" @selected(old('teacher_format', $instructor->teacher_format) === 'hybrid')>هجين</option>
                </select>
                @error('teacher_format')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="experience">سنوات الخبرة <span aria-hidden="true">*</span></label>
                <input id="experience" name="experience" type="number" min="0" max="80" step="1" value="{{ old('experience', $instructor->experience) }}" required>
                @error('experience')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="description">الوصف <span aria-hidden="true">*</span></label>
                <textarea id="description" name="description" rows="5" maxlength="10000" required>{{ old('description', $instructor->description) }}</textarea>
                @error('description')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <div class="program-feature-heading">
                    <div><label>اللغات <span aria-hidden="true">*</span></label><small>أضف لغة أو أكثر.</small></div>
                    <button class="program-button program-button-secondary" type="button" data-instructor-list-add="language">إضافة لغة</button>
                </div>
                <div class="instructor-repeat-list" data-instructor-repeat-list data-field="language">
                    @foreach (old('language') ?: ($instructor->language ?: ['']) as $language)
                        <div class="program-feature-row">
                            <input type="text" name="language[]" value="{{ $language }}" maxlength="80" placeholder="مثال: العربية" aria-label="لغة" required>
                            <button class="program-feature-remove" type="button" aria-label="حذف اللغة">حذف</button>
                        </div>
                    @endforeach
                </div>
                @error('language')<span class="program-field-error">{{ $message }}</span>@enderror
                @foreach ($errors->get('language.*') as $languageErrors)
                    @foreach ($languageErrors as $error)<span class="program-field-error">{{ $error }}</span>@endforeach
                @endforeach
            </div>
            <div class="program-field program-field-full">
                <div class="program-feature-heading">
                    <div><label>مجالات التركيز <span aria-hidden="true">*</span></label><small>أضف مجال تركيز واحدًا أو أكثر.</small></div>
                    <button class="program-button program-button-secondary" type="button" data-instructor-list-add="teaching_focus">إضافة مجال</button>
                </div>
                <div class="instructor-repeat-list" data-instructor-repeat-list data-field="teaching_focus">
                    @foreach (old('teaching_focus') ?: ($instructor->teaching_focus ?: ['']) as $focus)
                        <div class="program-feature-row">
                            <input type="text" name="teaching_focus[]" value="{{ $focus }}" maxlength="150" placeholder="مثال: تطوير الويب" aria-label="مجال تركيز" required>
                            <button class="program-feature-remove" type="button" aria-label="حذف مجال التركيز">حذف</button>
                        </div>
                    @endforeach
                </div>
                @error('teaching_focus')<span class="program-field-error">{{ $message }}</span>@enderror
                @foreach ($errors->get('teaching_focus.*') as $focusErrors)
                    @foreach ($focusErrors as $error)<span class="program-field-error">{{ $error }}</span>@endforeach
                @endforeach
            </div>
            <div class="program-field program-field-full">
                <label for="picture">الصورة الشخصية @if (! $instructor->exists)<span aria-hidden="true">*</span>@endif</label>
                <input id="picture" name="picture" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @required(! $instructor->exists) data-instructor-picture-input>
                <small>JPG أو PNG أو WEBP، وبحجم لا يتجاوز 4 ميجابايت.</small>
                @error('picture')<span class="program-field-error">{{ $message }}</span>@enderror
                <div class="program-picture-preview-wrap">
                    @if ($instructor->picture)
                        <img class="program-picture-preview" src="{{ asset('storage/'.$instructor->picture) }}" alt="الصورة الشخصية الحالية" data-instructor-picture-preview>
                    @else
                        <img class="program-picture-preview" src="" alt="معاينة الصورة الشخصية" data-instructor-picture-preview hidden>
                    @endif
                </div>
            </div>
            <div class="program-field program-field-full">
                <div class="program-feature-heading">
                    <div><label>الشهادات والمؤهلات</label><small>اختياري. أضف اسم وصورة لكل شهادة.</small></div>
                    <button class="program-button program-button-secondary" type="button" data-instructor-certificate-add>إضافة شهادة</button>
                </div>
                @if ($instructor->exists && $instructor->certificates->isNotEmpty())
                    <div class="instructor-certificates-list">
                        @foreach ($instructor->certificates as $certificate)
                            <label class="instructor-certificate-item">
                                <img src="{{ asset('storage/'.$certificate->picture) }}" alt="" loading="lazy">
                                <span>{{ $certificate->name }}</span>
                                <span class="instructor-certificate-remove">
                                    <input type="checkbox" name="remove_certificates[]" value="{{ $certificate->id }}" @checked(in_array((string) $certificate->id, old('remove_certificates', []), true))>
                                    حذف الشهادة
                                </span>
                            </label>
                            <div class="instructor-certificate-row">
                                <label>اسم الشهادة (بالعربية)
                                    <input type="text" name="certificate_translations[{{ $certificate->id }}][name_ar]" value="{{ old('certificate_translations.'.$certificate->id.'.name_ar', $certificate->name_ar) }}" maxlength="200" dir="rtl">
                                </label>
                                <label>اسم الشهادة (بالصينية)
                                    <input type="text" name="certificate_translations[{{ $certificate->id }}][name_zh]" value="{{ old('certificate_translations.'.$certificate->id.'.name_zh', $certificate->name_zh) }}" maxlength="200" lang="zh-CN">
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div class="instructor-certificate-inputs" data-instructor-certificate-list>
                    @foreach (old('certificates', []) as $certificateIndex => $certificate)
                        <div class="instructor-certificate-row">
                            <label>اسم الشهادة
                                <input type="text" name="certificates[{{ $certificateIndex }}][name]" value="{{ $certificate['name'] ?? '' }}" maxlength="200" required>
                            </label>
                            <label>اسم الشهادة (بالعربية)
                                <input type="text" name="certificates[{{ $certificateIndex }}][name_ar]" value="{{ $certificate['name_ar'] ?? '' }}" maxlength="200" dir="rtl">
                            </label>
                            <label>اسم الشهادة (بالصينية)
                                <input type="text" name="certificates[{{ $certificateIndex }}][name_zh]" value="{{ $certificate['name_zh'] ?? '' }}" maxlength="200" lang="zh-CN">
                            </label>
                            <label>صورة الشهادة
                                <input type="file" name="certificates[{{ $certificateIndex }}][picture]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                            </label>
                            <button class="program-feature-remove" type="button">حذف الصف</button>
                        </div>
                    @endforeach
                </div>
                <template data-instructor-certificate-template>
                    <div class="instructor-certificate-row">
                        <label>اسم الشهادة
                            <input type="text" name="certificates[__INDEX__][name]" maxlength="200" required>
                        </label>
                        <label>اسم الشهادة (بالعربية)
                            <input type="text" name="certificates[__INDEX__][name_ar]" maxlength="200" dir="rtl">
                        </label>
                        <label>اسم الشهادة (بالصينية)
                            <input type="text" name="certificates[__INDEX__][name_zh]" maxlength="200" lang="zh-CN">
                        </label>
                        <label>صورة الشهادة
                            <input type="file" name="certificates[__INDEX__][picture]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                        </label>
                        <button class="program-feature-remove" type="button">حذف الصف</button>
                    </div>
                </template>
                @foreach ($errors->get('certificates.*.name') as $certificateErrors)
                    @foreach ($certificateErrors as $error)<span class="program-field-error">{{ $error }}</span>@endforeach
                @endforeach
                @foreach ($errors->get('certificates.*.picture') as $certificateErrors)
                    @foreach ($certificateErrors as $error)<span class="program-field-error">{{ $error }}</span>@endforeach
                @endforeach
                @error('certificates')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        @include('admin.partials.translation-fields', ['model' => $instructor, 'fields' => [
            ['name' => 'name', 'label' => 'اسم المدرب', 'max' => 150],
            ['name' => 'title_job', 'label' => 'المسمى الوظيفي', 'max' => 150],
            ['name' => 'specialization', 'label' => 'التخصص', 'max' => 150],
            ['name' => 'description', 'label' => 'الوصف', 'type' => 'textarea', 'max' => 10000],
            ['name' => 'language', 'label' => 'اللغات', 'type' => 'list', 'max' => 80, 'itemLabel' => 'اللغة', 'addLabel' => 'إضافة لغة'],
            ['name' => 'teaching_focus', 'label' => 'مجالات التركيز', 'type' => 'list', 'max' => 150, 'itemLabel' => 'مجال التركيز', 'addLabel' => 'إضافة مجال'],
        ]])

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.instructors.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit">{{ $instructor->exists ? 'حفظ التعديلات' : 'إضافة المدرب' }}</button>
        </div>
    </form>
</div>
@endsection
