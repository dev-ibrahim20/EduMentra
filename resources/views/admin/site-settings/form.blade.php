@extends('admin.layouts.app')

@section('title', 'إعدادات الموقع | EduMentra')

@section('content')
<div class="dashboard-page programs-page site-settings-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة الموقع <span aria-hidden="true">/</span> الإعدادات العامة</p>
            <h1>إعدادات الموقع</h1>
            <p class="page-description">أدر فيديو الموقع وبيانات العنوان والتواصل. تُحفظ هذه البيانات كسجل إعدادات واحد.</p>
        </div>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form class="panel program-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.site-settings.update') }}">
        @csrf
        @method('PUT')

        <div class="program-form-grid">
            <div class="program-field program-field-full">
                <label for="video">فيديو الموقع @if (! $siteSetting->exists)<span aria-hidden="true">*</span>@endif</label>
                <input id="video" name="video" type="file" accept=".mp4,.webm,video/mp4,video/webm" @required(! $siteSetting->exists)>
                <small>
                    @if ($siteSetting->exists)
                        اترك الحقل فارغًا للاحتفاظ بالفيديو الحالي، أو ارفع فيديو جديدًا لاستبداله. الحد الأقصى 100 ميجابايت.
                    @else
                        ارفع ملف MP4 أو WEBM بحجم لا يتجاوز 100 ميجابايت.
                    @endif
                </small>
                @error('video')<span class="program-field-error">{{ $message }}</span>@enderror
                @if ($siteSetting->video)
                    <video class="site-settings-video-preview" controls preload="metadata">
                        <source src="{{ asset('storage/'.$siteSetting->video) }}">
                        المتصفح لا يدعم عرض الفيديو.
                    </video>
                @endif
            </div>
            <div class="program-field program-field-full">
                <label for="address">العنوان <span aria-hidden="true">*</span></label>
                <textarea id="address" name="address" rows="3" maxlength="2000" autocomplete="street-address" required>{{ old('address', $siteSetting->address) }}</textarea>
                @error('address')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="phone">رقم الهاتف <span aria-hidden="true">*</span></label>
                <input id="phone" name="phone" type="tel" inputmode="tel" maxlength="16" value="{{ old('phone', $siteSetting->phone) }}" placeholder="+201234567890" autocomplete="tel" dir="ltr" required>
                @error('phone')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="gmail">البريد الإلكتروني <span aria-hidden="true">*</span></label>
                <input id="gmail" name="gmail" type="email" maxlength="254" value="{{ old('gmail', $siteSetting->gmail) }}" autocomplete="email" dir="ltr" required>
                @error('gmail')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="whatsapp_number">رقم واتساب <span aria-hidden="true">*</span></label>
                <input id="whatsapp_number" name="whatsapp_number" type="tel" inputmode="tel" maxlength="16" value="{{ old('whatsapp_number', $siteSetting->whatsapp_number) }}" placeholder="+201234567890" dir="ltr" required>
                @error('whatsapp_number')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        @include('admin.partials.translation-fields', ['model' => $siteSetting, 'fields' => [
            ['name' => 'address', 'label' => 'العنوان', 'type' => 'textarea', 'max' => 2000, 'rows' => 3],
        ]])

        <div class="program-form-actions">
            <button class="program-button program-button-primary" type="submit">حفظ الإعدادات</button>
        </div>
    </form>
</div>
@endsection
