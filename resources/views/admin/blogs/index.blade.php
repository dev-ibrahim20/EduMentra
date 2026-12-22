@extends('admin.layouts.app')

@section('title', 'المدونات | EduMentra')

@section('content')
<div class="dashboard-page programs-page blogs-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة المحتوى <span aria-hidden="true">/</span> المدونات</p>
            <h1>المدونات</h1>
            <p class="page-description">أضف مقالات المدونة وأسئلتها وإجاباتها، وعدّل المحتوى وقتما تحتاج.</p>
        </div>
        <a class="program-button program-button-primary" href="{{ route('admin.blogs.create') }}">
            <span aria-hidden="true">＋</span>
            إضافة مدونة
        </a>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif

    <section class="program-summary" aria-label="ملخص المدونات">
        <span class="program-summary-icon" aria-hidden="true">▤</span>
        <span><small>إجمالي المدونات</small><strong>{{ number_format($totalCount) }}</strong></span>
    </section>

    <section class="panel program-panel" aria-labelledby="blog-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="blog-list-title">قائمة المدونات</h2>
                <p>المدونات المسجلة على الموقع</p>
            </div>
            <form class="program-search" method="GET" action="{{ route('admin.blogs.index') }}">
                <label class="visually-hidden" for="blog-search">ابحث في المدونات</label>
                <input id="blog-search" type="search" name="search" value="{{ $search }}" maxlength="150" placeholder="ابحث بالاسم أو التصنيف">
                <button class="program-button program-button-secondary" type="submit">بحث</button>
                @if ($search !== '')
                    <a class="program-clear" href="{{ route('admin.blogs.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($blogs->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">▤</span>
                <h3>{{ $search !== '' ? 'لم نعثر على نتائج' : 'لا توجد مدونات حتى الآن' }}</h3>
                <p>{{ $search !== '' ? 'جرّب البحث بكلمات أخرى.' : 'ابدأ بإضافة أول مدونة.' }}</p>
                @if ($search === '')
                    <a class="program-button program-button-primary" href="{{ route('admin.blogs.create') }}">إضافة أول مدونة</a>
                @endif
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">المدونة</th>
                            <th scope="col">مدة القراءة</th>
                            <th scope="col">التصنيفات</th>
                            <th scope="col">الأسئلة</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($blogs as $blog)
                            <tr>
                                <td data-label="المدونة">
                                    <div class="program-identity">
                                        @if ($blog->picture)
                                            <img src="{{ asset('storage/'.$blog->picture) }}" alt="" loading="lazy">
                                        @else
                                            <span class="blog-no-picture" aria-hidden="true">▤</span>
                                        @endif
                                        <span class="blog-list-copy">
                                            <strong>{{ $blog->name_en ?? $blog->name }}</strong>
                                            <small>{{ $blog->short_description_en ?? $blog->short_description }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td data-label="مدة القراءة">
                                    {{ $blog->reading_time ? $blog->reading_time.' دقيقة' : '—' }}
                                </td>
                                <td data-label="التصنيفات">
                                    <div class="blog-tags">
                                        @if ($blog->tag_one)
                                            <span class="program-tag">{{ $blog->tag_one }}</span>
                                        @endif
                                        @if ($blog->tag_two)
                                            <span class="program-tag">{{ $blog->tag_two }}</span>
                                        @endif
                                        @if (! $blog->tag_one && ! $blog->tag_two)
                                            <span>—</span>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="الأسئلة">{{ count($blog->title ?? []) }}</td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.blogs.edit', $blog) }}">تعديل</a>
                                        <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" data-admin-confirm-form data-confirm-item="{{ $blog->name_en ?? $blog->name }}">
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
            <div class="program-pagination">{{ $blogs->links() }}</div>
        @endif
    </section>
</div>
@endsection
