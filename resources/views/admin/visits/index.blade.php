@extends('admin.layouts.app')

@section('title', 'رحلات الزوار | EduMentra')

@section('content')
<div class="dashboard-page programs-page visits-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">أداء الموقع <span aria-hidden="true">/</span> رحلات الزوار</p>
            <h1>رحلات الزوار</h1>
            <p class="page-description">كل زائر دخل الموقع: جه منين، فتح أنهي صفحات، ضغط على إيه، ووقف فين.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.traffic') }}">أداء الموقع</a>
    </section>

    <section class="panel program-panel" aria-labelledby="visit-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="visit-list-title">آخر الزيارات</h2>
                <p>{{ number_format($visits->total()) }} زيارة</p>
            </div>
            <form class="program-search" method="GET" action="{{ route('admin.visits.index') }}">
                <label class="visually-hidden" for="visit-source-filter">فلترة حسب المصدر</label>
                <select id="visit-source-filter" name="source" aria-label="فلترة حسب المصدر">
                    <option value="">كل المصادر</option>
                    @foreach ($sourceFilters as $value => $label)
                        <option value="{{ $value }}" @selected($source === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <label class="visit-filter-check">
                    <input type="checkbox" name="submitted" value="1" @checked($submittedOnly)>
                    أرسلوا نموذج بس
                </label>
                <button class="program-button program-button-secondary" type="submit">فلترة</button>
                @if ($source !== '' || $submittedOnly)
                    <a class="program-clear" href="{{ route('admin.visits.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($visits->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">↝</span>
                <h3>لا توجد زيارات حتى الآن</h3>
                <p>أول ما حد يفتح الموقع هتظهر رحلته هنا.</p>
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">الوقت</th>
                            <th scope="col">المصدر</th>
                            <th scope="col">الجهاز</th>
                            <th scope="col">أول صفحة</th>
                            <th scope="col">عدد الصفحات</th>
                            <th scope="col">الضغطات</th>
                            <th scope="col">وقف عند</th>
                            <th scope="col">المدة</th>
                            <th scope="col">النتيجة</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($visits as $visit)
                            @php
                                $views = $visit->pageViews->where('type', \App\Models\PageView::TypeView);
                                $submission = $visit->pageViews->firstWhere('type', \App\Models\PageView::TypeSubmission);
                            @endphp
                            <tr>
                                <td data-label="الوقت">{{ $visit->created_at->locale('ar')->isoFormat('D MMM، h:mm a') }}</td>
                                <td data-label="المصدر"><span class="visit-source visit-source-{{ $visit->source }}">{{ $visit->sourceLabel() }}</span></td>
                                <td data-label="الجهاز">{{ $visit->deviceLabel() }}</td>
                                <td data-label="أول صفحة">{{ $views->first()?->label() ?? '—' }}</td>
                                <td data-label="عدد الصفحات">{{ $views->count() }}</td>
                                <td data-label="الضغطات">{{ $visit->pageViews->where('type', \App\Models\PageView::TypeClick)->count() }}</td>
                                <td data-label="وقف عند">{{ $views->last()?->label() ?? '—' }}</td>
                                <td data-label="المدة">{{ \App\Models\Visit::formatDuration($visit->journeyDurationSeconds()) }}</td>
                                <td data-label="النتيجة">
                                    @if ($submission)
                                        <span class="visit-result visit-result-success">✓ {{ $submission->label() }}</span>
                                    @else
                                        <span class="visit-result">تصفح بس</span>
                                    @endif
                                </td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.visits.show', $visit) }}">الرحلة</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="program-pagination">{{ $visits->links() }}</div>
        @endif
    </section>
</div>
@endsection
