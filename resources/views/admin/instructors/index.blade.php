@extends('admin.layouts.app')

@section('title', 'المدربون | EduMentra')

@section('content')
<div class="dashboard-page programs-page instructors-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة التعليم <span aria-hidden="true">/</span> المدربون</p>
            <h1>المدربون</h1>
            <p class="page-description">أدر ملفات المدربين وتخصصاتهم ولغاتهم وشهاداتهم.</p>
        </div>
        <a class="program-button program-button-primary" href="{{ route('admin.instructors.create') }}">
            <span aria-hidden="true">＋</span>
            إضافة مدرب
        </a>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif

    <section class="program-summary" aria-label="ملخص المدربين">
        <span class="program-summary-icon" aria-hidden="true">♙</span>
        <span><small>إجمالي المدربين</small><strong>{{ number_format($totalCount) }}</strong></span>
        <span class="program-summary-note">تُدار صور الشهادات وأسماؤها مع كل مدرب.</span>
    </section>

    <section class="panel program-panel" aria-labelledby="instructor-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="instructor-list-title">قائمة المدربين</h2>
                <p>{{ $search !== '' ? 'نتائج البحث عن: '.$search : 'كل المدربين المسجلين' }}</p>
            </div>
            <form class="program-search" method="GET" action="{{ route('admin.instructors.index') }}">
                <label class="visually-hidden" for="instructor-search">ابحث في المدربين</label>
                <input id="instructor-search" type="search" name="search" value="{{ $search }}" placeholder="ابحث بالاسم أو التخصص">
                <button class="program-button program-button-secondary" type="submit">بحث</button>
                @if ($search !== '')
                    <a class="program-clear" href="{{ route('admin.instructors.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($instructors->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">♙</span>
                <h3>{{ $search !== '' ? 'لا يوجد مدربون مطابقون' : 'لا يوجد مدربون حتى الآن' }}</h3>
                <p>{{ $search !== '' ? 'جرّب البحث بكلمات أخرى.' : 'أضف أول مدرب ليظهر في هذه القائمة.' }}</p>
                @if ($search === '')
                    <a class="program-button program-button-primary" href="{{ route('admin.instructors.create') }}">إضافة أول مدرب</a>
                @endif
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">المدرب</th>
                            <th scope="col">التخصص</th>
                            <th scope="col">اللغات</th>
                            <th scope="col">نمط التدريس</th>
                            <th scope="col">الخبرة</th>
                            <th scope="col">الشهادات</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($instructors as $instructor)
                            <tr>
                                <td data-label="المدرب">
                                    <div class="instructor-identity">
                                        <img src="{{ asset('storage/'.$instructor->picture) }}" alt="" loading="lazy">
                                        <span><strong>{{ $instructor->name }}</strong><small>{{ $instructor->title_job }}</small></span>
                                    </div>
                                </td>
                                <td data-label="التخصص">
                                    <div class="instructor-specialization">
                                        <strong>{{ $instructor->specialization }}</strong>
                                        <small>{{ implode('، ', $instructor->teaching_focus) }}</small>
                                    </div>
                                </td>
                                <td data-label="اللغات">{{ implode('، ', $instructor->language) }}</td>
                                <td data-label="نمط التدريس">{{ match ($instructor->teacher_format) { 'online' => 'أونلاين', 'in_person' => 'حضوري', 'hybrid' => 'هجين' } }}</td>
                                <td data-label="الخبرة">{{ number_format($instructor->experience) }} سنة</td>
                                <td data-label="الشهادات">{{ number_format($instructor->certificates_count) }}</td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.instructors.edit', $instructor) }}">تعديل</a>
                                        <form method="POST" action="{{ route('admin.instructors.destroy', $instructor) }}" data-admin-confirm-form data-confirm-item="{{ 'المدرب '.$instructor->name }}">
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
            <div class="program-pagination">{{ $instructors->links() }}</div>
        @endif
    </section>
</div>
@endsection
