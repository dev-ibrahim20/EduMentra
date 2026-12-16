@extends('admin.layouts.app')

@section('title', 'الفعاليات | EduMentra')

@section('content')
<div class="dashboard-page programs-page events-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة المحتوى <span aria-hidden="true">/</span> الفعاليات</p>
            <h1>الفعاليات</h1>
            <p class="page-description">أدر مواعيد الفعاليات ومعلوماتها وأسعارها من لوحة الإدارة.</p>
        </div>
        <a class="program-button program-button-primary" href="{{ route('admin.events.create') }}">
            <span aria-hidden="true">＋</span>
            إضافة فعالية
        </a>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="program-alert program-alert-error" role="alert">{{ session('error') }}</div>
    @endif

    <section class="program-summary" aria-label="ملخص الفعاليات">
        <span class="program-summary-icon" aria-hidden="true">▦</span>
        <span><small>إجمالي الفعاليات</small><strong>{{ number_format($totalCount) }}</strong></span>
        <span class="program-summary-note">بيانات الفعاليات محفوظة وتُدار من لوحة الإدارة فقط.</span>
    </section>

    <section class="panel program-panel" aria-labelledby="event-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="event-list-title">قائمة الفعاليات</h2>
                <p>مواعيد الفعاليات المسجلة وتفاصيلها</p>
            </div>
            <form class="program-search" method="GET" action="{{ route('admin.events.index') }}">
                <label class="visually-hidden" for="event-search">ابحث في الفعاليات</label>
                <input id="event-search" type="search" name="search" value="{{ $search }}" placeholder="ابحث بالاسم أو العنوان أو المكان">
                <button class="program-button program-button-secondary" type="submit">بحث</button>
                @if ($search !== '')
                    <a class="program-clear" href="{{ route('admin.events.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($events->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">▦</span>
                <h3>{{ $search !== '' ? 'لا توجد فعاليات مطابقة' : 'لا توجد فعاليات حتى الآن' }}</h3>
                <p>{{ $search !== '' ? 'جرّب البحث بكلمات أخرى.' : 'ابدأ بإضافة أول فعالية.' }}</p>
                @if ($search === '')
                    <a class="program-button program-button-primary" href="{{ route('admin.events.create') }}">إضافة أول فعالية</a>
                @endif
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">الفعالية</th>
                            <th scope="col">التاريخ والموعد</th>
                            <th scope="col">المكان</th>
                            <th scope="col">المدة</th>
                            <th scope="col">السعر</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                            <tr>
                                <td data-label="الفعالية">
                                    <div class="event-identity">
                                        <strong>{{ $event->name }}</strong>
                                        <span>{{ $event->title }}</span>
                                        <small>{{ \Illuminate\Support\Str::limit($event->description, 90) }}</small>
                                    </div>
                                </td>
                                <td data-label="التاريخ والموعد">
                                    <div class="event-date">
                                        <strong>{{ $event->date->format('Y/m/d') }}</strong>
                                        <span>{{ substr((string) $event->event_time, 0, 5) }}</span>
                                    </div>
                                </td>
                                <td data-label="المكان">{{ $event->location }}</td>
                                <td data-label="المدة">{{ number_format((float) $event->time, 2) }} {{ $event->duration_unit === 'hours' ? 'ساعة' : 'يوم' }}</td>
                                <td data-label="السعر">{{ number_format((float) $event->event_price, 2) }}</td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.events.edit', $event) }}">تعديل</a>
                                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" data-admin-confirm-form data-confirm-item="{{ $event->name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="program-action program-action-danger" type="submit">حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="program-pagination">{{ $events->links() }}</div>
        @endif
    </section>
</div>
@endsection
