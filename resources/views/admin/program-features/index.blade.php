@extends('admin.layouts.app')

@section('title', 'مميزات البرامج | EduMentra')

@section('content')
<div class="dashboard-page programs-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة المحتوى <span aria-hidden="true">/</span> مميزات البرامج</p>
            <h1>مميزات البرامج</h1>
            <p class="page-description">أضف مميزات كل برنامج بصورتها واسمها ووصفها وترتيب ظهورها.</p>
        </div>
        <a class="program-button program-button-primary" href="{{ route('admin.program-features.create', array_filter(['program_id' => $programId])) }}">
            <span aria-hidden="true">＋</span>
            إضافة ميزة
        </a>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif

    <section class="program-summary" aria-label="ملخص المميزات">
        <span class="program-summary-icon" aria-hidden="true">★</span>
        <span><small>إجمالي المميزات</small><strong>{{ number_format($totalCount) }}</strong></span>
        <span class="program-summary-note">تُرتب مميزات كل برنامج حسب الترقيم.</span>
    </section>

    <section class="panel program-panel" aria-labelledby="feature-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="feature-list-title">قائمة المميزات</h2>
                <p>{{ $programId !== null ? 'مميزات البرنامج المحدد' : 'مميزات كل البرامج' }}</p>
            </div>
            <form class="program-search" method="GET" action="{{ route('admin.program-features.index') }}">
                <label class="visually-hidden" for="feature-program-filter">فلترة حسب البرنامج</label>
                <select id="feature-program-filter" name="program_id">
                    <option value="">كل البرامج</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}" @selected((string) $programId === (string) $program->id)>{{ $program->name }}</option>
                    @endforeach
                </select>
                <label class="visually-hidden" for="feature-search">ابحث في المميزات</label>
                <input id="feature-search" type="search" name="search" value="{{ $search }}" placeholder="ابحث باسم الميزة أو وصفها">
                <button class="program-button program-button-secondary" type="submit">بحث</button>
                @if ($search !== '' || $programId !== null)
                    <a class="program-clear" href="{{ route('admin.program-features.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($features->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">★</span>
                <h3>{{ $programs->isEmpty() ? 'أضف برنامجًا أولًا' : ($search !== '' ? 'لا توجد مميزات مطابقة' : 'لا توجد مميزات حتى الآن') }}</h3>
                <p>{{ $programs->isEmpty() ? 'يجب إنشاء برنامج قبل إضافة مميزاته.' : 'أضف ميزة وحدد البرنامج التابعة له.' }}</p>
                @if ($programs->isEmpty())
                    <a class="program-button program-button-primary" href="{{ route('admin.programs.create') }}">إضافة برنامج</a>
                @elseif ($search === '')
                    <a class="program-button program-button-primary" href="{{ route('admin.program-features.create', array_filter(['program_id' => $programId])) }}">إضافة ميزة</a>
                @endif
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">الترقيم</th>
                            <th scope="col">الميزة</th>
                            <th scope="col">الوصف</th>
                            <th scope="col">البرنامج</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($features as $feature)
                            <tr>
                                <td data-label="الترقيم"><span class="program-tag">{{ $feature->numberLabel() }}</span></td>
                                <td data-label="الميزة">
                                    <div class="program-identity">
                                        <img src="{{ $feature->pictureUrl() }}" alt="" loading="lazy">
                                        <strong>{{ $feature->name }}</strong>
                                    </div>
                                </td>
                                <td data-label="الوصف"><p class="program-description-cell">{{ $feature->description }}</p></td>
                                <td data-label="البرنامج">{{ $feature->program->name }}</td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.program-features.edit', $feature) }}">تعديل</a>
                                        <form method="POST" action="{{ route('admin.program-features.destroy', $feature) }}" data-admin-confirm-form data-confirm-item="{{ $feature->name }}">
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
            <div class="program-pagination">{{ $features->links() }}</div>
        @endif
    </section>
</div>
@endsection
