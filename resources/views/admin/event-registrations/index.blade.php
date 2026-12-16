@extends('admin.layouts.app')

@section('title', 'تسجيلات الفعاليات | EduMentra')

@section('content')
<div class="dashboard-page programs-page event-registrations-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة الفعاليات <span aria-hidden="true">/</span> تسجيلات الحضور</p>
            <h1>تسجيلات الفعاليات</h1>
            <p class="page-description">تابع بيانات المسجلين وعدد الحضور والتكلفة المحسوبة لكل تسجيل.</p>
        </div>
        <a class="program-button program-button-primary" href="{{ route('admin.event-registrations.create') }}">
            <span aria-hidden="true">＋</span>
            إضافة تسجيل
        </a>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif

    <section class="program-summary" aria-label="ملخص تسجيلات الفعاليات">
        <span class="program-summary-icon" aria-hidden="true">♧</span>
        <span><small>إجمالي التسجيلات</small><strong>{{ number_format($totalCount) }}</strong></span>
        <span class="registration-attendee-total"><small>إجمالي الحضور المسجل</small><strong>{{ number_format($totalAttendees) }}</strong></span>
        <span class="program-summary-note">تُحسب التكلفة من سعر الفعالية وقت التسجيل.</span>
    </section>

    @if ($events->isEmpty())
        <div class="program-alert program-alert-error" role="alert">
            لا توجد فعاليات لربط التسجيلات بها.
            <a href="{{ route('admin.events.create') }}">إضافة فعالية</a>
        </div>
    @endif

    <section class="panel program-panel" aria-labelledby="registration-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="registration-list-title">قائمة التسجيلات</h2>
                <p>{{ $eventId !== null ? 'التسجيلات التابعة للفعالية المحددة' : 'كل تسجيلات حضور الفعاليات' }}</p>
            </div>
            <form class="program-search" method="GET" action="{{ route('admin.event-registrations.index') }}">
                <label class="visually-hidden" for="registration-event-filter">فلترة حسب الفعالية</label>
                <select id="registration-event-filter" name="event_id" aria-label="فلترة حسب الفعالية">
                    <option value="">كل الفعاليات</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" @selected((string) $eventId === (string) $event->id)>{{ $event->name }}</option>
                    @endforeach
                </select>
                <label class="visually-hidden" for="registration-search">ابحث في التسجيلات</label>
                <input id="registration-search" type="search" name="search" value="{{ $search }}" placeholder="ابحث بالاسم أو الواتساب">
                <button class="program-button program-button-secondary" type="submit">بحث</button>
                @if ($search !== '' || $eventId !== null)
                    <a class="program-clear" href="{{ route('admin.event-registrations.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($registrations->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">♧</span>
                <h3>{{ $search !== '' || $eventId !== null ? 'لا توجد تسجيلات مطابقة' : 'لا توجد تسجيلات حتى الآن' }}</h3>
                <p>{{ $search !== '' || $eventId !== null ? 'جرّب البحث أو اختيار فعالية أخرى.' : 'ستظهر التسجيلات هنا، ويمكنك إضافتها أو إدارتها من لوحة التحكم.' }}</p>
                @if ($search === '' && $eventId === null && $events->isNotEmpty())
                    <a class="program-button program-button-primary" href="{{ route('admin.event-registrations.create') }}">إضافة أول تسجيل</a>
                @endif
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">المسجل</th>
                            <th scope="col">الفعالية</th>
                            <th scope="col">واتساب</th>
                            <th scope="col">الجنسية</th>
                            <th scope="col">عدد الحضور</th>
                            <th scope="col">التكلفة</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($registrations as $registration)
                            <tr>
                                <td data-label="المسجل">
                                    <div class="registration-identity">
                                        <strong>{{ $registration->name }}</strong>
                                        @if ($registration->notes !== null && $registration->notes !== '')
                                            <small>{{ \Illuminate\Support\Str::limit($registration->notes, 80) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="الفعالية">{{ $registration->event->name }}</td>
                                <td data-label="واتساب" dir="ltr">{{ $registration->whatsapp_number }}</td>
                                <td data-label="الجنسية">{{ $registration->nationality }}</td>
                                <td data-label="عدد الحضور">{{ number_format($registration->count) }}</td>
                                <td data-label="التكلفة">{{ number_format((float) $registration->cost, 2) }}</td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.event-registrations.edit', $registration) }}">تعديل</a>
                                        <form method="POST" action="{{ route('admin.event-registrations.destroy', $registration) }}" data-admin-confirm-form data-confirm-item="{{ 'تسجيل '.$registration->name }}">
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
            <div class="program-pagination">{{ $registrations->links() }}</div>
        @endif
    </section>
</div>
@endsection
