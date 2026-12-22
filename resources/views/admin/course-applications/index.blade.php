@extends('admin.layouts.app')

@section('title', 'طلبات الكورسات | EduMentra')

@section('content')
<div class="dashboard-page programs-page course-applications-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة الكورسات <span aria-hidden="true">/</span> طلبات التقديم</p>
            <h1>طلبات التقديم على الكورسات</h1>
            <p class="page-description">تابع بيانات المتقدمين والكورس والمستوى ونمط التعلم المفضل.</p>
        </div>
        <a class="program-button program-button-primary" href="{{ route('admin.course-applications.create') }}">
            <span aria-hidden="true">＋</span>
            إضافة طلب
        </a>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif

    <section class="program-summary" aria-label="ملخص طلبات التقديم">
        <span class="program-summary-icon" aria-hidden="true">♧</span>
        <span><small>إجمالي الطلبات</small><strong>{{ number_format($totalCount) }}</strong></span>
        <span class="program-summary-note">بيانات المتقدمين متاحة لفريق الإدارة المسجل فقط.</span>
    </section>

    @if ($courses->isEmpty())
        <div class="program-alert program-alert-error" role="alert">
            لا توجد كورسات لربط طلبات التقديم بها.
            <a href="{{ route('admin.courses.create') }}">إضافة كورس</a>
        </div>
    @endif

    <section class="panel program-panel" aria-labelledby="course-application-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="course-application-list-title">قائمة طلبات التقديم</h2>
                <p>{{ $requiredCourseId !== null ? 'طلبات الكورس المحدد' : 'كل الطلبات المسجلة' }}</p>
            </div>
            <form class="program-search" method="GET" action="{{ route('admin.course-applications.index') }}">
                <label class="visually-hidden" for="application-course-filter">فلترة حسب الكورس</label>
                <select id="application-course-filter" name="required_course_id" aria-label="فلترة حسب الكورس">
                    <option value="">كل الكورسات</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) $requiredCourseId === (string) $course->id)>
                            {{ $course->program->name }} — {{ $course->course_instructor }}
                        </option>
                    @endforeach
                </select>
                <label class="visually-hidden" for="application-search">ابحث في طلبات التقديم</label>
                <input id="application-search" type="search" name="search" value="{{ $search }}" placeholder="ابحث بالاسم أو الواتساب أو المدينة">
                <button class="program-button program-button-secondary" type="submit">بحث</button>
                @if ($search !== '' || $requiredCourseId !== null)
                    <a class="program-clear" href="{{ route('admin.course-applications.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($applications->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">♧</span>
                <h3>{{ $search !== '' || $requiredCourseId !== null ? 'لا توجد طلبات مطابقة' : 'لا توجد طلبات تقديم حتى الآن' }}</h3>
                <p>{{ $search !== '' || $requiredCourseId !== null ? 'جرّب البحث أو اختيار كورس آخر.' : 'ستظهر طلبات المتقدمين هنا، ويمكنك إضافتها أو إدارتها من لوحة التحكم.' }}</p>
                @if ($search === '' && $requiredCourseId === null && $courses->isNotEmpty())
                    <a class="program-button program-button-primary" href="{{ route('admin.course-applications.create') }}">إضافة أول طلب</a>
                @endif
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">المتقدم</th>
                            <th scope="col">الكورس</th>
                            <th scope="col">العرض والسعر</th>
                            <th scope="col">واتساب</th>
                            <th scope="col">المدينة والجنسية</th>
                            <th scope="col">المستوى</th>
                            <th scope="col">نمط التعلم</th>
                            <th scope="col">لغة التواصل</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($applications as $application)
                            <tr>
                                <td data-label="المتقدم">
                                    <div class="application-identity">
                                        <strong>{{ $application->name }}</strong>
                                        <span>{{ $application->gender === 'male' ? 'ذكر' : 'أنثى' }} · {{ number_format($application->age) }} سنة</span>
                                        @if ($application->message_note !== null && $application->message_note !== '')
                                            <small>{{ \Illuminate\Support\Str::limit($application->message_note, 70) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="الكورس">
                                    <div class="application-course">
                                        <strong>{{ $application->requiredCourse->program->name }}</strong>
                                        <small>{{ $application->requiredCourse->course_instructor }}</small>
                                    </div>
                                </td>
                                <td data-label="العرض والسعر">
                                    @if ($application->offer_snapshot !== null)
                                        <div class="application-course">
                                            <strong>{{ $application->offer_snapshot['name'] ?? 'عرض مختار' }}</strong>
                                            <small>عدد الطلاب: {{ isset($application->offer_snapshot['count_student']) ? number_format((int) $application->offer_snapshot['count_student']) : '—' }}</small>
                                            <small>نسبة الخصم: {{ isset($application->offer_snapshot['discount_percentage']) ? number_format((float) $application->offer_snapshot['discount_percentage'], 2).'%' : '—' }}</small>
                                            <small>بعد الخصم: {{ isset($application->offer_snapshot['price_after_discount']) ? '$'.number_format((float) $application->offer_snapshot['price_after_discount'], 2) : '—' }}</small>
                                            <small>قبل الخصم: {{ isset($application->offer_snapshot['price']) ? '$'.number_format((float) $application->offer_snapshot['price'], 2) : '—' }}</small>
                                        </div>
                                    @else
                                        <span>بدون عرض</span>
                                    @endif
                                </td>
                                <td data-label="واتساب" dir="ltr">{{ $application->whatsapp_number }}</td>
                                <td data-label="المدينة والجنسية">{{ $application->city }}، {{ $application->nationality }}</td>
                                <td data-label="المستوى">{{ match ($application->current_level) { 'beginner' => 'مبتدئ', 'intermediate' => 'متوسط', 'advanced' => 'متقدم' } }}</td>
                                <td data-label="نمط التعلم">{{ match ($application->learning_mode) { 'online' => 'أونلاين', 'in_person' => 'حضوري', 'hybrid' => 'هجين' } }}</td>
                                <td data-label="لغة التواصل">{{ match ($application->language_communication) { 'ar' => 'العربية', 'en' => 'الإنجليزية', 'both' => 'العربية والإنجليزية', 'other' => 'أخرى' } }}</td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.course-applications.show', $application) }}">عرض الطلب</a>
                                        <a class="program-action" href="{{ route('admin.course-applications.edit', $application) }}">تعديل</a>
                                        <form method="POST" action="{{ route('admin.course-applications.destroy', $application) }}" data-admin-confirm-form data-confirm-item="{{ 'طلب '.$application->name }}">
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
            <div class="program-pagination">{{ $applications->links() }}</div>
        @endif
    </section>
</div>
@endsection
