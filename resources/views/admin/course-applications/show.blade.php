@extends('admin.layouts.app')

@section('title', 'تفاصيل طلب التقديم | EduMentra')

@section('content')
<div class="dashboard-page programs-page course-applications-page application-details-page">
    @php
        $offerSnapshot = $courseApplication->offer_snapshot;
    @endphp

    <section class="page-heading">
        <div>
            <p class="eyebrow">
                <a href="{{ route('admin.course-applications.index') }}">طلبات الكورسات</a>
                <span aria-hidden="true">/</span>
                تفاصيل الطلب
            </p>
            <h1>تفاصيل طلب التقديم</h1>
            <p class="page-description">عرض بيانات المتقدم والكورس والعرض المختار بالكامل.</p>
        </div>
        <div class="application-details-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.course-applications.index') }}">العودة للطلبات</a>
            <a class="program-button program-button-primary" href="{{ route('admin.course-applications.edit', $courseApplication) }}">تعديل الطلب</a>
        </div>
    </section>

    <div class="application-details-layout">
        <section class="panel program-panel application-details-panel" aria-labelledby="applicant-details-title">
            <div class="program-toolbar">
                <div>
                    <h2 id="applicant-details-title">بيانات المتقدم</h2>
                    <p>رقم الطلب: #{{ $courseApplication->id }}</p>
                </div>
            </div>
            <dl class="application-details-grid">
                <div class="application-detail">
                    <dt>الاسم</dt>
                    <dd>{{ $courseApplication->name }}</dd>
                </div>
                <div class="application-detail">
                    <dt>النوع</dt>
                    <dd>{{ $courseApplication->gender === 'male' ? 'ذكر' : 'أنثى' }}</dd>
                </div>
                <div class="application-detail">
                    <dt>رقم واتساب</dt>
                    <dd dir="ltr">{{ $courseApplication->whatsapp_number }}</dd>
                </div>
                <div class="application-detail">
                    <dt>العمر</dt>
                    <dd>{{ number_format($courseApplication->age) }} سنة</dd>
                </div>
                <div class="application-detail">
                    <dt>الجنسية</dt>
                    <dd>{{ $courseApplication->nationality }}</dd>
                </div>
                <div class="application-detail">
                    <dt>المدينة</dt>
                    <dd>{{ $courseApplication->city }}</dd>
                </div>
                <div class="application-detail">
                    <dt>المستوى الحالي</dt>
                    <dd>{{ match ($courseApplication->current_level) { 'beginner' => 'مبتدئ', 'intermediate' => 'متوسط', 'advanced' => 'متقدم' } }}</dd>
                </div>
                <div class="application-detail">
                    <dt>نمط التعلم</dt>
                    <dd>{{ match ($courseApplication->learning_mode) { 'online' => 'أونلاين', 'in_person' => 'حضوري', 'hybrid' => 'هجين' } }}</dd>
                </div>
                <div class="application-detail">
                    <dt>لغة التواصل</dt>
                    <dd>{{ match ($courseApplication->language_communication) { 'ar' => 'العربية', 'en' => 'الإنجليزية', 'both' => 'العربية والإنجليزية', 'other' => 'أخرى' } }}</dd>
                </div>
                <div class="application-detail application-detail-wide">
                    <dt>الرسالة أو ملاحظات المتقدم</dt>
                    <dd class="application-detail-long-text">{{ trim($courseApplication->message_note ?? '') !== '' ? $courseApplication->message_note : 'لا توجد ملاحظات.' }}</dd>
                </div>
            </dl>
        </section>

        <section class="panel program-panel application-details-panel" aria-labelledby="course-details-title">
            <div class="program-toolbar">
                <div>
                    <h2 id="course-details-title">بيانات الكورس</h2>
                    <p>الكورس المرتبط بطلب التقديم.</p>
                </div>
            </div>
            <dl class="application-details-grid">
                <div class="application-detail application-detail-wide">
                    <dt>اسم البرنامج</dt>
                    <dd>{{ $courseApplication->requiredCourse?->program?->name ?? 'غير متاح' }}</dd>
                </div>
                <div class="application-detail">
                    <dt>مدرس الكورس</dt>
                    <dd>{{ $courseApplication->requiredCourse?->course_instructor ?? 'غير متاح' }}</dd>
                </div>
                <div class="application-detail">
                    <dt>مدة الكورس</dt>
                    <dd>{{ $courseApplication->requiredCourse?->durationLabel() ?? 'غير متاح' }}</dd>
                </div>
            </dl>
        </section>

        <section class="panel program-panel application-details-panel application-details-panel-wide" aria-labelledby="offer-details-title">
            <div class="program-toolbar">
                <div>
                    <h2 id="offer-details-title">العرض المختار</h2>
                    <p>تفاصيل العرض والأسعار المحفوظة وقت تقديم الطلب.</p>
                </div>
            </div>
            @if (is_array($offerSnapshot))
                @php
                    $offerDurationValue = isset($offerSnapshot['course_hours'])
                        ? (float) $offerSnapshot['course_hours']
                        : null;
                    $offerDuration = $offerDurationValue === null
                        ? null
                        : rtrim(rtrim(number_format($offerDurationValue, 2, '.', ''), '0'), '.');
                    $offerDurationUnit = match ($offerSnapshot['duration_unit'] ?? null) {
                        'hours' => match ($offerDurationValue) {
                            1.0 => 'ساعة واحدة',
                            2.0 => 'ساعتان',
                            default => 'ساعات',
                        },
                        'days' => match ($offerDurationValue) {
                            1.0 => 'يوم واحد',
                            2.0 => 'يومان',
                            default => 'أيام',
                        },
                        'months' => match ($offerDurationValue) {
                            1.0 => 'شهر واحد',
                            2.0 => 'شهران',
                            default => 'شهور',
                        },
                        default => '',
                    };
                @endphp
                <dl class="application-details-grid">
                    <div class="application-detail">
                        <dt>رقم العرض</dt>
                        <dd>{{ $offerSnapshot['offer_id'] ?? '—' }}</dd>
                    </div>
                    <div class="application-detail">
                        <dt>اسم العرض</dt>
                        <dd>{{ $offerSnapshot['name'] ?? '—' }}</dd>
                    </div>
                    <div class="application-detail">
                        <dt>عدد الطلاب</dt>
                        <dd>{{ isset($offerSnapshot['count_student']) ? number_format((int) $offerSnapshot['count_student']) : '—' }}</dd>
                    </div>
                    <div class="application-detail">
                        <dt>السعر قبل الخصم</dt>
                        <dd>{{ isset($offerSnapshot['price']) ? '$'.number_format((float) $offerSnapshot['price'], 2) : '—' }}</dd>
                    </div>
                    <div class="application-detail">
                        <dt>السعر بعد الخصم</dt>
                        <dd>{{ isset($offerSnapshot['price_after_discount']) ? '$'.number_format((float) $offerSnapshot['price_after_discount'], 2) : '—' }}</dd>
                    </div>
                    <div class="application-detail">
                        <dt>نسبة الخصم</dt>
                        <dd>{{ isset($offerSnapshot['discount_percentage']) ? number_format((float) $offerSnapshot['discount_percentage'], 2).'%' : '—' }}</dd>
                    </div>
                    <div class="application-detail">
                        <dt>قيمة التوفير</dt>
                        <dd>{{ isset($offerSnapshot['savings']) ? '$'.number_format((float) $offerSnapshot['savings'], 2) : '—' }}</dd>
                    </div>
                    <div class="application-detail">
                        <dt>مدة الكورس في العرض</dt>
                        <dd>{{ $offerDuration !== null ? trim($offerDuration.' '.$offerDurationUnit) : '—' }}</dd>
                    </div>
                    <div class="application-detail">
                        <dt>سعر الساعة</dt>
                        <dd>{{ isset($offerSnapshot['hourly_price']) ? '$'.number_format((float) $offerSnapshot['hourly_price'], 2) : '—' }}</dd>
                    </div>
                </dl>
            @else
                <p class="application-no-offer">لم يتم اختيار عرض لهذا الطلب.</p>
            @endif
        </section>

        <section class="application-request-meta" aria-label="معلومات تسجيل الطلب">
            <span>تاريخ التقديم: {{ $courseApplication->created_at?->format('Y-m-d h:i A') ?? 'غير متاح' }}</span>
            <span>آخر تحديث: {{ $courseApplication->updated_at?->format('Y-m-d h:i A') ?? 'غير متاح' }}</span>
        </section>
    </div>
</div>
@endsection
