@extends('admin.layouts.app')

@section('title', ($customerReview->exists ? 'تعديل رأي العميل' : 'إضافة رأي جديد').' | EduMentra')

@section('content')
<div class="dashboard-page reviews-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.customer-reviews.index') }}">آراء العملاء</a> <span aria-hidden="true">/</span> {{ $customerReview->exists ? 'تعديل رأي' : 'إضافة رأي' }}</p>
            <h1>{{ $customerReview->exists ? 'تعديل رأي العميل' : 'إضافة رأي جديد' }}</h1>
            <p class="page-description">أضف تفاصيل التجربة لتظهر بشكل أنيق لزوار المنصة.</p>
        </div>
        <a class="review-button review-button-secondary" href="{{ route('admin.customer-reviews.index') }}">العودة للآراء</a>
    </section>

    @if ($errors->any())
        <div class="review-alert review-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات التالية:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="review-editor-layout">
        <form
            class="panel review-form-panel"
            method="POST"
            action="{{ $customerReview->exists ? route('admin.customer-reviews.update', $customerReview) : route('admin.customer-reviews.store') }}"
            enctype="multipart/form-data"
        >
            @csrf
            @if ($customerReview->exists)
                @method('PUT')
            @endif

            <div class="review-form-section-heading">
                <span class="review-section-number">01</span>
                <span><strong>بيانات العميل</strong><small>أخبرنا من صاحب هذه التجربة</small></span>
            </div>
            <div class="review-form-grid">
                <div class="review-field">
                    <label for="name">اسم العميل <span class="review-required" aria-hidden="true">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name', $customerReview->name) }}" maxlength="150" autocomplete="name" required aria-describedby="name-error">
                    @error('name')
                        <span class="review-error" id="name-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="review-field">
                    <label for="system_type">النظام المستخدم <span class="review-required" aria-hidden="true">*</span></label>
                    <input id="system_type" name="system_type" type="text" value="{{ old('system_type', $customerReview->system_type) }}" maxlength="100" required aria-describedby="system-type-error">
                    @error('system_type')
                        <span class="review-error" id="system-type-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="review-form-section-heading">
                <span class="review-section-number">02</span>
                <span><strong>تفاصيل التجربة</strong><small>اكتب رأي العميل كما تريد عرضه</small></span>
            </div>
            <div class="review-form-grid">
                <div class="review-field review-field-wide">
                    <label for="comment">نص الرأي <span class="review-required" aria-hidden="true">*</span></label>
                    <textarea id="comment" name="comment" rows="6" maxlength="5000" placeholder="اكتب تجربة العميل هنا..." required aria-describedby="comment-hint comment-error">{{ old('comment', $customerReview->comment) }}</textarea>
                    <span class="review-field-hint" id="comment-hint">اكتب تعليقًا واضحًا ومختصرًا. الحد الأقصى 5000 حرف.</span>
                    @error('comment')
                        <span class="review-error" id="comment-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="review-form-section-heading">
                <span class="review-section-number">03</span>
                <span><strong>الصورة الشخصية</strong><small>أضف صورة لتجعل الرأي أكثر قربًا</small></span>
            </div>
            <div class="review-form-grid">
                <div class="review-field review-field-wide">
                    <label for="image">صورة العميل <span class="review-optional">اختياري</span></label>
                    <div class="review-upload-box">
                        <img
                            class="review-current-image"
                            src="{{ $customerReview->image_path ? url('storage/'.$customerReview->image_path) : '' }}"
                            alt="{{ $customerReview->image_path ? 'صورة '.$customerReview->name : 'معاينة الصورة المختارة' }}"
                            data-review-image-preview
                            @if (! $customerReview->image_path) hidden @endif
                        >
                        <span class="review-upload-icon" data-review-upload-icon aria-hidden="true" @if ($customerReview->image_path) hidden @endif>
                            <svg viewBox="0 0 24 24"><path d="M12 16V4m-5 5 5-5 5 5"></path><path d="M20 16.5v2A2.5 2.5 0 0 1 17.5 21h-11A2.5 2.5 0 0 1 4 18.5v-2"></path></svg>
                        </span>
                        <span class="review-upload-copy">
                            <strong data-review-upload-title>{{ $customerReview->image_path ? 'اختر صورة جديدة لاستبدال الحالية' : 'اختر صورة من جهازك' }}</strong>
                            <small data-review-upload-filename>{{ $customerReview->image_path ? 'يمكنك اختيار صورة أخرى لتحديثها' : 'JPG أو PNG أو WEBP — حتى 2 ميجابايت' }}</small>
                        </span>
                        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" aria-describedby="image-hint image-error" data-review-image-input>
                        <span class="review-upload-action">استعراض الملفات</span>
                    </div>
                    @if ($customerReview->image_path)
                        <a class="review-image-full-link" href="{{ url('storage/'.$customerReview->image_path) }}" target="_blank" rel="noopener noreferrer">
                            فتح الصورة الحالية بالحجم الكامل
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4h6v6m-11 5L20 4"></path><path d="M18 13v6a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h6"></path></svg>
                        </a>
                    @endif
                    <span class="review-field-hint" id="image-hint">الحد الأقصى للأبعاد 3000 × 3000 بكسل.</span>
                    @error('image')
                        <span class="review-error" id="image-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            @include('admin.partials.translation-fields', ['model' => $customerReview, 'gridClass' => 'review-form-grid', 'fieldClass' => 'review-field', 'wideClass' => 'review-field-wide', 'errorClass' => 'review-error', 'firstSectionNumber' => 4, 'fields' => [
            ['name' => 'name', 'label' => 'اسم العميل', 'max' => 150],
            ['name' => 'system_type', 'label' => 'النظام المستخدم', 'max' => 100],
            ['name' => 'comment', 'label' => 'نص الرأي', 'type' => 'textarea', 'max' => 5000, 'rows' => 6],
        ]])

            <div class="review-form-actions">
                <a class="review-button review-button-secondary" href="{{ route('admin.customer-reviews.index') }}">إلغاء</a>
                <button class="review-button review-button-primary" type="submit">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"></path></svg>
                    {{ $customerReview->exists ? 'حفظ التعديلات' : 'حفظ الرأي' }}
                </button>
            </div>
        </form>

        <aside class="review-editor-aside">
            <section class="review-editor-tip">
                <span class="review-tip-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z"></path><path d="m19 14 1.2 2.8L23 18l-2.8 1.2L19 22l-1.2-2.8L15 18l2.8-1.2L19 14Z"></path></svg>
                </span>
                <h2>نصيحة سريعة</h2>
                <p>الرأي الصادق والمختصر يترك أثرًا أكبر. تأكد من وضوح اسم العميل ونوع النظام قبل الحفظ.</p>
            </section>
            <section class="review-editor-checklist">
                <h2>قبل الحفظ</h2>
                <ul>
                    <li><span aria-hidden="true">✓</span> اسم العميل مكتوب بشكل صحيح</li>
                    <li><span aria-hidden="true">✓</span> نوع النظام محدد بوضوح</li>
                    <li><span aria-hidden="true">✓</span> التعليق خالٍ من الأخطاء</li>
                </ul>
            </section>
        </aside>
    </div>
</div>
@endsection
