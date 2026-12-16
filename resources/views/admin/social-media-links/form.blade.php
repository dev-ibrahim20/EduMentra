@extends('admin.layouts.app')

@section('title', ($socialMediaLink->exists ? 'تعديل رابط' : 'إضافة رابط').' | EduMentra')

@section('content')
<div class="dashboard-page social-media-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.social-media-links.index') }}">السوشيال ميديا</a> <span aria-hidden="true">/</span> {{ $socialMediaLink->exists ? 'تعديل رابط' : 'إضافة رابط' }}</p>
            <h1>{{ $socialMediaLink->exists ? 'تعديل رابط المنصة' : 'إضافة رابط جديد' }}</h1>
            <p class="page-description">أدخل بيانات الحساب وحدد ترتيبه وحالة تفعيله.</p>
        </div>
        <a class="social-button social-button-secondary" href="{{ route('admin.social-media-links.index') }}">العودة للروابط</a>
    </section>

    @if ($errors->any())
        <div class="social-alert social-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="social-editor-layout">
        <form
            class="panel social-form-panel"
            method="POST"
            action="{{ $socialMediaLink->exists ? route('admin.social-media-links.update', $socialMediaLink) : route('admin.social-media-links.store') }}"
        >
            @csrf
            @if ($socialMediaLink->exists)
                @method('PUT')
            @endif

            <div class="social-form-heading">
                <span class="social-form-heading-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.1 0l3-3A5 5 0 0 0 13 2.9l-1.7 1.7"></path><path d="M14 11a5 5 0 0 0-7.1 0l-3 3A5 5 0 0 0 11 21.1l1.7-1.7"></path></svg>
                </span>
                <span><strong>بيانات الحساب</strong><small>الحقول المعلّمة بنجمة مطلوبة</small></span>
            </div>

            <div class="social-form-grid">
                <div class="social-field">
                    <label for="platform">اسم المنصة <span aria-hidden="true">*</span></label>
                    <input id="platform" name="platform" type="text" value="{{ old('platform', $socialMediaLink->platform) }}" maxlength="80" placeholder="مثال: Instagram أو LinkedIn" required aria-describedby="platform-error">
                    <small>اكتب اسم المنصة أو الحساب كما تريد عرضه.</small>
                    @error('platform')
                        <span class="social-field-error" id="platform-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="social-field">
                    <label for="url">رابط الحساب <span aria-hidden="true">*</span></label>
                    <input id="url" name="url" type="url" value="{{ old('url', $socialMediaLink->url) }}" maxlength="2048" placeholder="https://example.com/your-account" dir="ltr" required aria-describedby="url-hint url-error">
                    <small id="url-hint">يجب أن يبدأ الرابط بـ https:// أو http://</small>
                    @error('url')
                        <span class="social-field-error" id="url-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="social-form-divider"></div>
            <div class="social-form-heading social-form-heading-secondary">
                <span class="social-form-heading-icon social-form-heading-icon-soft" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"></path><circle cx="8" cy="6" r="2"></circle><circle cx="15" cy="12" r="2"></circle><circle cx="10" cy="18" r="2"></circle></svg>
                </span>
                <span><strong>الترتيب والحالة</strong><small>يمكنك تعديل هذه الإعدادات لاحقًا</small></span>
            </div>

            <div class="social-form-grid social-form-settings">
                <div class="social-field">
                    <label for="sort_order">ترتيب العرض</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" max="65535" step="1" value="{{ old('sort_order', $socialMediaLink->exists ? $socialMediaLink->sort_order : 0) }}" required aria-describedby="sort-order-hint sort-order-error">
                    <small id="sort-order-hint">الرقم الأصغر يظهر أولًا.</small>
                    @error('sort_order')
                        <span class="social-field-error" id="sort-order-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="social-field social-field-status">
                    <span class="social-field-label">حالة الرابط</span>
                    <label class="social-toggle">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $socialMediaLink->exists ? $socialMediaLink->is_active : true))>
                        <span class="social-toggle-track" aria-hidden="true"><i></i></span>
                        <span class="social-toggle-copy"><strong>رابط مفعّل</strong><small>إلغاء التفعيل يخفيه عند استخدام الروابط النشطة.</small></span>
                    </label>
                </div>
            </div>

            <div class="social-form-actions">
                <a class="social-button social-button-secondary" href="{{ route('admin.social-media-links.index') }}">إلغاء</a>
                <button class="social-button social-button-primary" type="submit">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"></path></svg>
                    {{ $socialMediaLink->exists ? 'حفظ التعديلات' : 'حفظ الرابط' }}
                </button>
            </div>
        </form>

        <aside class="social-editor-aside">
            <section class="social-editor-tip">
                <span class="social-tip-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.1 0l3-3A5 5 0 0 0 13 2.9l-1.7 1.7"></path><path d="M14 11a5 5 0 0 0-7.1 0l-3 3A5 5 0 0 0 11 21.1l1.7-1.7"></path></svg>
                </span>
                <h2>عن روابط الحسابات</h2>
                <p>تُحفظ الروابط هنا لإدارتها فقط. سنحدد مكان ظهورها في الموقع لاحقًا حسب اختيارك.</p>
            </section>
            <section class="social-editor-tip social-editor-tip-security">
                <span class="social-tip-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"></path><path d="m9 12 2 2 4-4"></path></svg>
                </span>
                <h2>رابط آمن</h2>
                <p>نقبل روابط HTTP وHTTPS فقط، ونرفض صيغ الروابط غير الآمنة.</p>
            </section>
        </aside>
    </div>
</div>
@endsection
