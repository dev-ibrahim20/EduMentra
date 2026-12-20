@extends('admin.layouts.app')

@section('title', 'البرامج | EduMentra')

@section('content')
<div class="dashboard-page programs-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة المحتوى <span aria-hidden="true">/</span> البرامج</p>
            <h1>البرامج</h1>
            <p class="page-description">أدر البرامج التعليمية بصورة مستقلة عن الكورسات التابعة لها.</p>
        </div>
        <a class="program-button program-button-primary" href="{{ route('admin.programs.create') }}">
            <span aria-hidden="true">＋</span>
            إضافة برنامج
        </a>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="program-alert program-alert-error" role="alert">{{ session('error') }}</div>
    @endif

    <section class="program-summary" aria-label="ملخص البرامج">
        <span class="program-summary-icon" aria-hidden="true">▤</span>
        <span><small>إجمالي البرامج</small><strong>{{ number_format($totalCount) }}</strong></span>
        <span class="program-summary-note">كل برنامج يمكن أن يحتوي على عدة كورسات مستقلة التفاصيل.</span>
    </section>

    <section class="panel program-panel" aria-labelledby="program-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="program-list-title">قائمة البرامج</h2>
                <p>البرامج المسجلة ومحتواها التعليمي</p>
            </div>
            <form class="program-search" method="GET" action="{{ route('admin.programs.index') }}">
                <label class="visually-hidden" for="program-search">ابحث في البرامج</label>
                <input id="program-search" type="search" name="search" value="{{ $search }}" placeholder="ابحث بالاسم أو التصنيف">
                <button class="program-button program-button-secondary" type="submit">بحث</button>
                @if ($search !== '')
                    <a class="program-clear" href="{{ route('admin.programs.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($programs->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">▤</span>
                <h3>{{ $search !== '' ? 'لم نعثر على نتائج' : 'لا توجد برامج حتى الآن' }}</h3>
                <p>{{ $search !== '' ? 'جرّب البحث بكلمات أخرى.' : 'ابدأ بإضافة برنامج، ثم أضف الكورسات التابعة له.' }}</p>
                @if ($search === '')
                    <a class="program-button program-button-primary" href="{{ route('admin.programs.create') }}">إضافة أول برنامج</a>
                @endif
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">البرنامج</th>
                            <th scope="col">التصنيف</th>
                            <th scope="col">الوصف</th>
                            <th scope="col">الكورسات</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($programs as $program)
                            <tr>
                                <td data-label="البرنامج">
                                    <div class="program-identity">
                                        <img src="{{ $program->pictureUrl() }}" alt="" loading="lazy">
                                        <strong>{{ $program->name }}</strong>
                                    </div>
                                </td>
                                <td data-label="التصنيف"><span class="program-tag">{{ $program->tag }}</span></td>
                                <td data-label="الوصف"><p class="program-description-cell">{{ $program->description }}</p></td>
                                <td data-label="الكورسات">
                                    <a class="program-course-count" href="{{ route('admin.courses.index', ['program_id' => $program->id]) }}">
                                        {{ number_format($program->program_details_count) }}
                                        <span>{{ $program->program_details_count === 1 ? 'كورس' : 'كورسات' }}</span>
                                    </a>
                                </td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.courses.index', ['program_id' => $program->id]) }}">عرض الكورسات</a>
                                        <a class="program-action" href="{{ route('admin.program-features.index', ['program_id' => $program->id]) }}">المميزات</a>
                                        <a class="program-action" href="{{ route('admin.programs.edit', $program) }}">تعديل</a>
                                        <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" data-admin-confirm-form data-confirm-item="{{ $program->name }}">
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
            <div class="program-pagination">{{ $programs->links() }}</div>
        @endif
    </section>
</div>
@endsection
