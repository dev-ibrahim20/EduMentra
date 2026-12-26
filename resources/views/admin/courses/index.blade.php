@extends('admin.layouts.app')

@section('title', 'الكورسات | EduMentra')

@section('content')
<div class="dashboard-page programs-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة المحتوى <span aria-hidden="true">/</span> الكورسات</p>
            <h1>الكورسات</h1>
            <p class="page-description">أدر كل الكورسات من صفحة مستقلة، وحدد البرنامج التابع له كل كورس.</p>
        </div>
        <a class="program-button program-button-primary" href="{{ route('admin.courses.create', request()->only('program_id')) }}">
            <span aria-hidden="true">＋</span>
            إضافة كورس
        </a>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="program-alert program-alert-error" role="alert">{{ session('error') }}</div>
    @endif

    <section class="program-summary" aria-label="ملخص الكورسات">
        <span class="program-summary-icon" aria-hidden="true">▤</span>
        <span><small>إجمالي الكورسات</small><strong>{{ number_format($totalCount) }}</strong></span>
        <span class="program-summary-note">يمكن نقل الكورس إلى برنامج آخر من صفحة التعديل.</span>
    </section>

    <section class="panel program-panel" aria-labelledby="course-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="course-list-title">قائمة الكورسات</h2>
                <p>{{ $programId !== null ? 'الكورسات التابعة للبرنامج المحدد' : 'كل الكورسات المسجلة في البرامج' }}</p>
            </div>
            <form class="program-search" method="GET" action="{{ route('admin.courses.index') }}">
                <label class="visually-hidden" for="course-program-filter">فلترة حسب البرنامج</label>
                <select id="course-program-filter" name="program_id" aria-label="فلترة حسب البرنامج">
                    <option value="">كل البرامج</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}" @selected((string) $programId === (string) $program->id)>{{ $program->name }}</option>
                    @endforeach
                </select>
                <label class="visually-hidden" for="course-search">ابحث في الكورسات</label>
                <input id="course-search" type="search" name="search" value="{{ $search }}" placeholder="ابحث باسم الكورس أو المدرب">
                <button class="program-button program-button-secondary" type="submit">بحث</button>
                @if ($search !== '' || $programId !== null)
                    <a class="program-clear" href="{{ route('admin.courses.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($courses->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">▤</span>
                <h3>{{ $programs->isEmpty() ? 'أضف برنامجًا أولًا' : ($search !== '' || $programId !== null ? 'لا توجد كورسات مطابقة' : 'لا توجد كورسات حتى الآن') }}</h3>
                <p>{{ $programs->isEmpty() ? 'يجب إنشاء برنامج قبل إضافة كورس وربطه به.' : 'ابدأ بإضافة كورس وحدد البرنامج الذي يتبعه.' }}</p>
                @if ($programs->isEmpty())
                    <a class="program-button program-button-primary" href="{{ route('admin.programs.create') }}">إضافة برنامج</a>
                @elseif ($search === '' && $programId === null)
                    <a class="program-button program-button-primary" href="{{ route('admin.courses.create') }}">إضافة أول كورس</a>
                @endif
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">الكورس</th>
                            <th scope="col">البرنامج</th>
                            <th scope="col">المدة</th>
                            <th scope="col">المستويات</th>
                            <th scope="col">المدرب</th>
                            <th scope="col">السعر</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr>
                                <td data-label="الكورس">
                                    <div class="program-identity">
                                        <img src="{{ $course->pictureUrl() }}" alt="" loading="lazy">
                                        <div class="course-identity">
                                            <strong>{{ $course->displayName() }}</strong>
                                            <small>{{ \Illuminate\Support\Str::limit($course->second_description, 90) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="البرنامج">
                                    <div class="course-identity">
                                        <strong>{{ $course->program->name }}</strong>
                                        <span><span class="program-tag">{{ $course->program->tag }}</span></span>
                                    </div>
                                </td>
                                <td data-label="المدة">{{ $course->durationLabel() }}</td>
                                <td data-label="المستويات">{{ number_format($course->number_of_levels) }}</td>
                                <td data-label="المدرب">{{ $course->course_instructor }}</td>
                                <td data-label="السعر">{{ number_format((float) $course->course_price, 2) }}</td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.courses.edit', $course) }}">تعديل</a>
                                        <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" data-admin-confirm-form data-confirm-item="{{ 'كورس '.$course->displayName() }}">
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
            <div class="program-pagination">{{ $courses->links() }}</div>
        @endif
    </section>
</div>
@endsection
