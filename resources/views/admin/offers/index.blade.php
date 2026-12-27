@extends('admin.layouts.app')

@section('title', 'العروض | EduMentra')

@section('content')
<div class="dashboard-page programs-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة المحتوى <span aria-hidden="true">/</span> العروض</p>
            <h1>العروض</h1>
            <p class="page-description">أدر الأسعار المخفضة واربط كل عرض بالكورسات المتاحة بالساعات.</p>
        </div>
        <a class="program-button program-button-primary" href="{{ route('admin.offers.create') }}">
            <span aria-hidden="true">＋</span>
            إضافة عرض
        </a>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif

    <section class="program-summary" aria-label="ملخص العروض">
        <span class="program-summary-icon" aria-hidden="true">٪</span>
        <span><small>إجمالي العروض</small><strong>{{ number_format($totalCount) }}</strong></span>
        <span class="program-summary-note">الساعات وسعر الساعة محسوبان لكل كورس، ونسبة الخصم محسوبة من السعرين.</span>
    </section>

    <section class="panel program-panel" aria-labelledby="offer-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="offer-list-title">قائمة العروض</h2>
                <p>الساعات وسعر الساعة يعتمدان على مدة كل كورس المرتبط بالعرض.</p>
            </div>
        </div>

        @if ($offers->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">٪</span>
                <h3>لا توجد عروض حتى الآن</h3>
                <p>أضف عرضًا واربطه بكورس واحد أو أكثر مسجل بوحدة الساعات.</p>
                <a class="program-button program-button-primary" href="{{ route('admin.offers.create') }}">إضافة أول عرض</a>
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">العرض</th>
                            <th scope="col">نوع السعر</th>
                            <th scope="col">عدد الطلاب</th>
                            <th scope="col">قبل الخصم</th>
                            <th scope="col">بعد الخصم</th>
                            <th scope="col">قيمة الخصم</th>
                            <th scope="col">الكورسات والساعات</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($offers as $offer)
                            <tr>
                                <td data-label="العرض"><strong>{{ $offer->name }}</strong></td>
                                <td data-label="نوع السعر">{{ $offer->isHourly() ? 'بالساعة' : 'إجمالي الكورس' }}</td>
                                <td data-label="عدد الطلاب">{{ number_format($offer->count_student) }}</td>
                                <td data-label="قبل الخصم">{{ number_format((float) $offer->price, 2) }}</td>
                                <td data-label="بعد الخصم">{{ number_format((float) $offer->price_after_discount, 2) }}</td>
                                <td data-label="قيمة الخصم">{{ number_format($offer->discountPercentage(), 2) }}%</td>
                                <td data-label="الكورسات والساعات">
                                    @forelse ($offer->courses as $course)
                                        <div class="course-identity">
                                            <strong>{{ $course->program?->name ?? 'برنامج غير متاح' }}</strong>
                                            <small>
                                                {{ number_format((float) $course->programming_duration, 2) }} ساعة
                                                @if ($offer->hourlyPriceFor($course) !== null)
                                                    — سعر الساعة بعد الخصم: {{ number_format($offer->hourlyPriceFor($course), 2) }}
                                                @endif
                                            </small>
                                        </div>
                                    @empty
                                        <span>لا توجد كورسات مرتبطة</span>
                                    @endforelse
                                </td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.offers.edit', $offer) }}">تعديل</a>
                                        <form method="POST" action="{{ route('admin.offers.destroy', $offer) }}" data-admin-confirm-form data-confirm-item="{{ 'العرض '.$offer->name }}">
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
            <div class="program-pagination">{{ $offers->links() }}</div>
        @endif
    </section>
</div>
@endsection
