@extends('admin.layouts.app')

@section('title', 'رحلة زائر | EduMentra')

@section('content')
<div class="dashboard-page programs-page visits-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">رحلات الزوار <span aria-hidden="true">/</span> زيارة #{{ $visit->id }}</p>
            <h1>رحلة الزائر</h1>
            <p class="page-description">{{ $visit->created_at->locale('ar')->isoFormat('dddd D MMMM YYYY، h:mm a') }}</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.visits.index') }}">رجوع للزيارات</a>
    </section>

    <section class="visit-facts" aria-label="بيانات الزيارة">
        <div><span>المصدر</span><strong><span class="visit-source visit-source-{{ $visit->source }}">{{ $visit->sourceLabel() }}</span></strong></div>
        <div><span>الجهاز</span><strong>{{ $visit->deviceLabel() }}</strong></div>
        <div><span>عدد الصفحات</span><strong>{{ $steps->where('pageView.type', \App\Models\PageView::TypeView)->count() }}</strong></div>
        <div><span>عدد الضغطات</span><strong>{{ $steps->where('pageView.type', \App\Models\PageView::TypeClick)->count() }}</strong></div>
        <div><span>مدة الرحلة</span><strong>{{ \App\Models\Visit::formatDuration($visit->journeyDurationSeconds()) }}</strong></div>
        @if ($visit->referrer_host)
            <div><span>جه من موقع</span><strong dir="ltr">{{ $visit->referrer_host }}</strong></div>
        @endif
        @if ($visit->utm_campaign)
            <div><span>الحملة</span><strong dir="ltr">{{ $visit->utm_campaign }}</strong></div>
        @endif
    </section>

    <section class="panel visit-timeline-panel" aria-labelledby="visit-timeline-title">
        <div class="panel-heading">
            <div>
                <h2 id="visit-timeline-title">الرحلة خطوة بخطوة</h2>
                <p>كل صفحة فتحها الزائر وكل زرار ضغط عليه، بالترتيب، وقعد قد إيه في كل صفحة.</p>
            </div>
        </div>

        @php($pageNumber = 0)
        <ol class="visit-timeline">
            @foreach ($steps as $step)
                @php($pageView = $step['pageView'])
                <li class="{{ $pageView->isSubmission() ? 'is-submission' : '' }} {{ $pageView->isClick() ? 'is-click' : '' }} {{ $loop->last ? 'is-last' : '' }}">
                    <span class="visit-timeline-dot" aria-hidden="true">{{ $pageView->isSubmission() ? '✓' : ($pageView->isClick() ? '👆' : ++$pageNumber) }}</span>
                    <div class="visit-timeline-body">
                        <div class="visit-timeline-title">
                            @if ($pageView->isClick())
                                <strong><span class="visit-click-kind">{{ $pageView->clickKind() }}</span> ضغط على «<bdi>{{ $pageView->label }}</bdi>»</strong>
                            @else
                                <strong>{{ $pageView->label() }}</strong>
                            @endif
                            <time datetime="{{ $pageView->created_at->toIso8601String() }}">{{ $pageView->created_at->format('h:i:s A') }}</time>
                        </div>
                        <small dir="ltr">{{ $pageView->isClick() && $pageView->target ? $pageView->target : $pageView->path }}</small>
                        @if ($pageView->isSubmission())
                            <span class="visit-result visit-result-success">أرسل النموذج بنجاح</span>
                        @elseif ($step['secondsOnPage'] !== null)
                            <span class="visit-time-on-page">قعد {{ \App\Models\Visit::formatDuration($step['secondsOnPage']) }}</span>
                        @endif
                        @if ($loop->last)
                            <span class="visit-exit">خرج من الموقع هنا</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </section>
</div>
@endsection
