@extends('admin.layouts.app')

@section('title', 'لوحة التحكم | EduMentra')

@section('content')
<div class="dashboard-page" id="overview">
    <section class="page-heading">
        <div>
            <p class="eyebrow">نظرة عامة</p>
            <h1>مرحبًا بك في EduMentra</h1>
            <p class="page-description">تابع أداء منصتك التعليمية من مكان واحد.</p>
        </div>
        <div class="heading-meta">
            <span class="system-status"><span></span> جميع الأنظمة تعمل</span>
            <span class="today-date">{{ now()->format('d/m/Y') }}</span>
        </div>
    </section>

    <section class="metric-grid" aria-label="مؤشرات المنصة">
        @foreach ($metrics as $metric)
            <article class="metric-card">
                <div class="metric-topline">
                    <span class="metric-label">{{ $metric['label'] }}</span>
                    <span class="metric-icon {{ $metric['iconClass'] }}" aria-hidden="true">
                        @if ($metric['icon'] === 'students')
                            <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="10" cy="7" r="4"></circle><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        @elseif ($metric['icon'] === 'courses')
                            <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"></path><path d="M8 7h8m-8 4h8"></path></svg>
                        @elseif ($metric['icon'] === 'attendance')
                            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18m-12 5 2 2 4-4"></path></svg>
                        @else
                            <svg viewBox="0 0 24 24"><path d="M12 2v20m5-15H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                        @endif
                    </span>
                </div>
                <strong class="metric-value {{ $metric['icon'] === 'revenue' ? 'currency-value' : '' }}">
                    {{ $metric['value'] }}@isset($metric['suffix']) <span>{{ $metric['suffix'] }}</span>@endisset
                </strong>
                <div class="metric-foot"><span class="metric-change">+{{ $metric['change'] }}</span><span>مقارنة بالشهر الماضي</span></div>
            </article>
        @endforeach
    </section>

    <section class="panel traffic-summary-panel" aria-labelledby="traffic-summary-title">
        <div class="panel-heading">
            <div>
                <h2 id="traffic-summary-title">أداء الموقع</h2>
                <p>الزوار ومصادر الزيارات خلال آخر 30 يوم</p>
            </div>
            <a class="text-link" href="{{ route('admin.traffic') }}">عرض التفاصيل <span aria-hidden="true">←</span></a>
        </div>
        <div class="traffic-summary-body">
            <div class="traffic-summary-stats">
                <div>
                    <span>إجمالي الزوار</span>
                    <strong>{{ number_format($traffic['visitors']) }}</strong>
                    <small class="traffic-summary-change {{ $traffic['visitorsChange'] < 0 ? 'is-down' : '' }}"><bdi>{{ $traffic['visitorsChange'] < 0 ? '↓' : '↑' }} {{ number_format(abs($traffic['visitorsChange']), 1) }}%</bdi></small>
                </div>
                <div>
                    <span>إرسال النماذج</span>
                    <strong>{{ number_format($traffic['submissions']) }}</strong>
                    <small>معدل تحويل <bdi>{{ number_format($traffic['conversionRate'], 2) }}%</bdi></small>
                </div>
            </div>
            <div class="traffic-summary-sources">
                <div class="traffic-summary-bar" role="img" aria-label="توزيع مصادر الزيارات">
                    @foreach ($traffic['sources'] as $source)
                        @if ($source['percentage'] > 0)
                            <span class="{{ $source['key'] }}-progress" style="width: {{ $source['percentage'] }}%"></span>
                        @endif
                    @endforeach
                </div>
                <ul class="traffic-summary-legend">
                    @foreach ($traffic['sources'] as $source)
                        <li><i class="{{ $source['key'] }}-progress" aria-hidden="true"></i><span>{{ $source['name'] }}</span><strong>{{ number_format($source['count']) }}</strong><small><bdi>{{ $source['percentage'] }}%</bdi></small></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <div class="dashboard-grid overview-grid">
        <section class="panel performance-panel" id="reports" aria-labelledby="performance-title">
            <div class="panel-heading">
                <div>
                    <h2 id="performance-title">أداء المنصة</h2>
                    <p>نشاط الطلاب خلال الأسبوع الحالي</p>
                </div>
                <span class="period-select">آخر 7 أيام <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5"></path></svg></span>
            </div>
            <div class="chart-legend"><span><i class="legend-current"></i> هذا الأسبوع</span><span><i class="legend-previous"></i> الأسبوع الماضي</span></div>
            <div class="activity-chart" role="img" aria-label="مقارنة نشاط الطلاب بين هذا الأسبوع والأسبوع الماضي">
                <div class="chart-axis">
                    @for ($step = 4; $step >= 0; $step--)
                        <span>{{ number_format($chartMax * $step / 4) }}</span>
                    @endfor
                </div>
                <div class="chart-area">
                    <div class="chart-gridlines"><i></i><i></i><i></i><i></i><i></i></div>
                    <div class="chart-columns">
                        @foreach ($weeklyActivity as $day)
                            <div class="chart-column">
                                <div class="bar-pair">
                                    <span class="chart-bar bar-previous" style="--bar-height: {{ $day['previous'] > 0 ? round(($day['previous'] / $chartMax) * 100) : 0 }}%"></span>
                                    <span class="chart-bar bar-current" style="--bar-height: {{ $day['current'] > 0 ? round(($day['current'] / $chartMax) * 100) : 0 }}%"></span>
                                </div>
                                <span>{{ $day['day'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="panel attendance-panel" id="attendance" aria-labelledby="attendance-title">
            <div class="panel-heading">
                <div>
                    <h2 id="attendance-title">ملخص النشاط والطلبات</h2>
                    <p>إجمالي الطلبات وتسجيلات الفعاليات</p>
                </div>
                <a class="text-link" href="{{ route('admin.course-applications.index') }}">التفاصيل</a>
            </div>
            <div class="attendance-summary">
                <div class="attendance-ring" style="--attendance-rate: {{ $attendance['rate'] }}%" role="img" aria-label="نسبة الحضور {{ $attendance['rate'] }} بالمئة">
                    <div><strong>{{ $attendance['rate'] }}<span>%</span></strong><small>طلبات الكورسات</small></div>
                </div>
                <div class="attendance-legend">
                    <div><span><i class="attendance-present"></i> طلبات الكورسات</span><strong>{{ $attendance['present'] }}</strong></div>
                    <div><span><i class="attendance-absent"></i> تسجيلات الفعاليات</span><strong>{{ $attendance['absent'] }}</strong></div>
                    <div><span><i class="attendance-late"></i> طلبات هذا الشهر</span><strong>{{ $attendance['late'] }}</strong></div>
                </div>
            </div>
            <div class="attendance-note"><span class="note-check" aria-hidden="true">✓</span><span>تغير النشاط الشهري <strong>{{ $activityChange }}%</strong> مقارنة بالشهر الماضي</span></div>
        </section>
    </div>

    <div class="dashboard-grid detail-grid">
        <section class="panel students-panel" id="students" aria-labelledby="students-title">
            <div class="panel-heading">
                <div>
                    <h2 id="students-title">أحدث المتقدمين</h2>
                    <p>آخر الطلبات المقدمة للكورسات</p>
                </div>
                <a class="text-link" href="{{ route('admin.course-applications.index') }}">عرض الكل <span aria-hidden="true">←</span></a>
            </div>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>الطالب</th><th>الدورة</th><th>تاريخ الانضمام</th><th>الحالة</th></tr></thead>
                    <tbody data-admin-search-list>
                        @foreach ($students as $student)
                            <tr data-admin-search-item>
                                <td><span class="student-cell"><span class="avatar {{ $student['avatarClass'] }}">{{ $student['initial'] }}</span><span><strong>{{ $student['name'] }}</strong><small>{{ $student['id'] }}</small></span></span></td>
                                <td>{{ $student['course'] }}</td>
                                <td>{{ $student['joinedAt'] }}</td>
                                <td><span class="status-pill {{ $student['statusClass'] }}">{{ $student['status'] }}</span></td>
                            </tr>
                        @endforeach
                        <tr data-admin-search-empty hidden><td colspan="4">لا توجد نتائج مطابقة.</td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel courses-panel" id="courses" aria-labelledby="courses-title">
            <div class="panel-heading">
                <div>
                    <h2 id="courses-title">الدورات الأكثر نشاطًا</h2>
                    <p>ترتيب الكورسات حسب عدد الطلبات</p>
                </div>
                <a class="text-link" href="{{ route('admin.courses.index') }}">كل الدورات <span aria-hidden="true">←</span></a>
            </div>
            <div class="course-list">
                @foreach ($courses as $course)
                    <article class="course-item">
                        <span class="course-mark {{ $course['markClass'] }}">{{ $course['initial'] }}</span>
                        <div class="course-info">
                            <div><strong>{{ $course['name'] }}</strong><span>{{ $course['students'] }} طالبًا</span></div>
                            <div class="progress-track"><i style="--progress: {{ $course['progress'] }}%"></i></div>
                        </div>
                        <span class="course-progress">{{ $course['progress'] }}%</span>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
