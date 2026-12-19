@extends('admin.layouts.app')

@section('title', ($contact->exists ? 'تعديل رسالة' : 'إضافة رسالة').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page contacts-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.contacts.index') }}">رسائل التواصل</a> <span aria-hidden="true">/</span> {{ $contact->exists ? 'تعديل رسالة' : 'إضافة رسالة' }}</p>
            <h1>{{ $contact->exists ? 'تعديل بيانات التواصل' : 'إضافة رسالة تواصل' }}</h1>
            <p class="page-description">أدخل الاسم والبريد الإلكتروني ورقم الهاتف ونص الرسالة.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.contacts.index') }}">العودة للرسائل</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form class="panel program-form" method="POST" action="{{ $contact->exists ? route('admin.contacts.update', $contact) : route('admin.contacts.store') }}">
        @csrf
        @if ($contact->exists)
            @method('PUT')
        @endif

        <div class="program-form-grid">
            <div class="program-field">
                <label for="name">الاسم <span aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $contact->name) }}" autocomplete="name" required>
                @error('name')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="email">البريد الإلكتروني <span aria-hidden="true">*</span></label>
                <input id="email" name="email" type="email" maxlength="254" value="{{ old('email', $contact->email) }}" autocomplete="email" dir="ltr" required>
                @error('email')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="phone">رقم الهاتف <span aria-hidden="true">*</span></label>
                <input id="phone" name="phone" type="tel" maxlength="30" value="{{ old('phone', $contact->phone) }}" autocomplete="tel" inputmode="tel" dir="ltr" required>
                @error('phone')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="course_id">الكورس <span aria-hidden="true">*</span></label>
                <select id="course_id" name="course_id" required>
                    <option value="" disabled @selected(! old('course_id', $contact->course_id))>اختر الكورس</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) old('course_id', $contact->course_id) === (string) $course->id)>
                            {{ $course->program?->name ?? 'Course '.$course->id }}
                        </option>
                    @endforeach
                </select>
                @error('course_id')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="learning_mode">طريقة التعلم <span aria-hidden="true">*</span></label>
                <select id="learning_mode" name="learning_mode" required>
                    @foreach (['online' => 'أونلاين', 'offline' => 'أوف لاين', 'hybrid' => 'هجين'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('learning_mode', $contact->learning_mode) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('learning_mode')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="nationality">الجنسية <span aria-hidden="true">*</span></label>
                <input id="nationality" name="nationality" type="text" maxlength="100" value="{{ old('nationality', $contact->nationality) }}" autocomplete="country-name" required>
                @error('nationality')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="message">الرسالة <span aria-hidden="true">*</span></label>
                <textarea id="message" name="message" rows="7" maxlength="10000" required>{{ old('message', $contact->message) }}</textarea>
                @error('message')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.contacts.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit">{{ $contact->exists ? 'حفظ التعديلات' : 'إضافة الرسالة' }}</button>
        </div>
    </form>
</div>
@endsection
