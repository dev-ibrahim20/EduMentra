@extends('admin.layouts.app')

@section('title', 'أداء الموقع | EduMentra')

@php
    $sourceIcons = [
        'facebook' => '<svg viewBox="0 0 24 24" class="traffic-icon-fill"><path d="M14 8.5V6.8c0-.8.5-1.3 1.4-1.3H17V2.2C16.6 2.1 15.5 2 14.3 2 11.7 2 10 3.6 10 6.4v2.1H7.2V12H10v10h4V12h2.8l.5-3.5z"></path></svg>',
        'instagram' => '<svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><path d="M17.5 6.5h.01"></path></svg>',
        'google' => '<svg viewBox="0 0 24 24" class="traffic-icon-fill"><path d="M21.6 10.2H12v3.9h5.5c-.5 2.5-2.6 3.9-5.5 3.9a6 6 0 1 1 3.9-10.6l2.9-2.8A10 10 0 1 0 12 22c5.8 0 9.8-4.1 9.8-9.8 0-.7-.1-1.3-.2-2z"></path></svg>',
        'direct' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"></path></svg>',
    ];
@endphp

@section('content')
<div class="dashboard-page traffic-page">
    <section class="traffic-heading">
        <div>
            <span class="traffic-eyebrow">تحليلات الموقع</span>
            <h1>أداء الموقع</h1>
            <p>تابع زوار موقعك ومعدلات التحويل ومصادر الزيارات.</p>
        </div>

        <nav class="traffic-periods" aria-label="الفترة الزمنية">
            @foreach ($periods as $period)
                <a href="{{ route('admin.traffic', ['days' => $period]) }}" class="{{ $period === $days ? 'is-active' : '' }}" @if ($period === $days) aria-current="page" @endif>
                    آخر {{ $period }} يوم
                </a>
            @endforeach
        </nav>
    </section>

    <section class="traffic-overview-grid" aria-label="ملخص أداء الموقع">
        @foreach ([
            ['class' => 'visitors-card', 'label' => 'إجمالي الزوار', 'value' => $visitors, 'change' => $visitorsChange, 'description' => 'زيارات الموقع خلال هذه الفترة', 'icon' => '<svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="10" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"></path></svg>'],
            ['class' => 'submissions-card', 'label' => 'إرسال النماذج', 'value' => $submissions, 'change' => $submissionsChange, 'description' => 'معدل تحويل <bdi>'.number_format($conversionRate, 2).'%</bdi>', 'icon' => '<svg viewBox="0 0 24 24"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><path d="M14 3v6h6M8 17l2.5-1 5-5-1.5-1.5-5 5z"></path></svg>'],
        ] as $card)
            <article class="traffic-overview-card {{ $card['class'] }}">
                <div class="traffic-card-top">
                    <span class="traffic-card-icon" aria-hidden="true">{!! $card['icon'] !!}</span>
                    <span class="traffic-card-status {{ $card['change'] < 0 ? 'is-down' : '' }}" title="مقارنة بالفترة السابقة">
                        <span aria-hidden="true">{{ $card['change'] < 0 ? '↓' : '↑' }}</span>
                        {{ number_format(abs($card['change']), 1) }}%
                    </span>
                </div>
                <p>{{ $card['label'] }}</p>
                <h2>{{ number_format($card['value']) }}</h2>
                <span class="traffic-card-description">{!! $card['description'] !!}</span>
            </article>
        @endforeach
    </section>

    <section class="traffic-card" aria-labelledby="traffic-sources-title">
        <div class="traffic-card-header">
            <div>
                <span class="traffic-eyebrow">توزيع الزوار</span>
                <h2 id="traffic-sources-title">مصادر الزيارات</h2>
                <p>تعرف على المصادر التي يأتي منها زوار موقعك.</p>
            </div>
            <div class="traffic-total">
                <span>إجمالي الزوار</span>
                <strong>{{ number_format($visitors) }}</strong>
            </div>
        </div>

        <div class="traffic-list">
            @foreach ($sources as $source)
                <div class="traffic-item">
                    <div class="traffic-source-info">
                        <div class="traffic-source-name">
                            <span class="traffic-source-icon {{ $source['key'] }}-icon" aria-hidden="true">{!! $sourceIcons[$source['key']] !!}</span>
                            <div>
                                <h3>{{ $source['name'] }}</h3>
                                <span>{{ $source['category'] }}</span>
                            </div>
                        </div>
                        <div class="traffic-source-numbers">
                            <strong>{{ number_format($source['count']) }}</strong>
                            <span><bdi>{{ $source['percentage'] }}%</bdi></span>
                        </div>
                    </div>
                    <div class="traffic-progress-track" role="progressbar" aria-label="{{ $source['name'] }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $source['percentage'] }}">
                        <div class="traffic-progress-fill {{ $source['key'] }}-progress" style="width: {{ $source['percentage'] }}%;"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="traffic-footer">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 11v5M12 8h.01"></path></svg>
            <span>يتم حساب نسب مصادر الزيارات من إجمالي زوار الموقع.</span>
        </div>
    </section>

    <section class="traffic-card" aria-labelledby="traffic-funnel-title">
        <div class="traffic-card-header">
            <div>
                <span class="traffic-eyebrow">رحلة الزائر</span>
                <h2 id="traffic-funnel-title">وصلوا لحد فين؟</h2>
                <p>عدد الزوار اللي وصلوا لكل خطوة في طريق التقديم على كورس.</p>
            </div>
            <a class="traffic-link-button" href="{{ route('admin.visits.index') }}">عرض رحلات الزوار <span aria-hidden="true">←</span></a>
        </div>
        <ol class="traffic-funnel">
            @foreach ($funnel as $step)
                <li>
                    <span class="traffic-funnel-step">{{ $loop->iteration }}</span>
                    <div class="traffic-funnel-body">
                        <div class="traffic-funnel-label"><strong>{{ $step['label'] }}</strong><span>{{ number_format($step['count']) }} زائر · <bdi>{{ $step['percentage'] }}%</bdi></span></div>
                        <div class="traffic-progress-track"><div class="traffic-progress-fill traffic-funnel-fill" style="width: {{ $step['percentage'] }}%;"></div></div>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    <div class="traffic-pages-grid">
        @foreach ([
            ['id' => 'top-pages', 'eyebrow' => 'الصفحات', 'title' => 'أكثر الصفحات زيارة', 'description' => 'عدد مرات فتح كل صفحة.', 'rows' => $topPages, 'showPercentage' => false, 'empty' => 'لسه مفيش صفحات متسجلة.'],
            ['id' => 'exit-pages', 'eyebrow' => 'الخروج', 'title' => 'صفحات الخروج', 'description' => 'آخر صفحة فتحها الزائر قبل ما يمشي.', 'rows' => $exitPages, 'showPercentage' => true, 'empty' => 'لسه مفيش رحلات متسجلة.'],
        ] as $panel)
            <section class="traffic-card traffic-pages-card" aria-labelledby="{{ $panel['id'] }}-title">
                <div class="traffic-card-header">
                    <div>
                        <span class="traffic-eyebrow">{{ $panel['eyebrow'] }}</span>
                        <h2 id="{{ $panel['id'] }}-title">{{ $panel['title'] }}</h2>
                        <p>{{ $panel['description'] }}</p>
                    </div>
                </div>
                @if ($panel['rows'] === [])
                    <p class="traffic-empty">{{ $panel['empty'] }}</p>
                @else
                    <ul class="traffic-page-list">
                        @foreach ($panel['rows'] as $row)
                            <li>
                                <div class="traffic-page-row">
                                    <span><strong>{{ $row['label'] }}</strong><small dir="ltr">{{ $row['path'] }}</small></span>
                                    <span class="traffic-page-count">{{ number_format($row['count']) }}@if ($panel['showPercentage']) <small><bdi>{{ $row['percentage'] }}%</bdi></small>@endif</span>
                                </div>
                                <div class="traffic-progress-track"><div class="traffic-progress-fill {{ $panel['showPercentage'] ? 'instagram-progress' : 'facebook-progress' }}" style="width: {{ $row['percentage'] }}%;"></div></div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endforeach
    </div>
</div>
@endsection
