@extends('admin.layouts.app')

@section('title', 'الإجراءات التعليمية | EduMentra')

@section('content')
<div class="dashboard-page programs-page learning-actions-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة المحتوى <span aria-hidden="true">/</span> الإجراءات التعليمية</p>
            <h1>الإجراءات التعليمية</h1>
            <p class="page-description">أدر العناوين والأوصاف والموضوعات مع صورتين لكل إجراء.</p>
        </div>
        <a class="program-button program-button-primary" href="{{ route('admin.learning-actions.create') }}">
            <span aria-hidden="true">＋</span>
            إضافة إجراء
        </a>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif

    <section class="program-summary" aria-label="ملخص الإجراءات التعليمية">
        <span class="program-summary-icon" aria-hidden="true">✓</span>
        <span><small>إجمالي الإجراءات</small><strong>{{ number_format($totalCount) }}</strong></span>
        <span class="program-summary-note">يحتوي كل إجراء على صورتين بالضبط.</span>
    </section>

    <section class="panel program-panel" aria-labelledby="learning-action-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="learning-action-list-title">قائمة الإجراءات</h2>
                <p>{{ $search !== '' ? 'نتائج البحث عن: '.$search : 'كل الإجراءات التعليمية المسجلة' }}</p>
            </div>
            <form class="program-search" method="GET" action="{{ route('admin.learning-actions.index') }}">
                <label class="visually-hidden" for="learning-action-search">ابحث في الإجراءات التعليمية</label>
                <input id="learning-action-search" type="search" name="search" value="{{ $search }}" placeholder="ابحث بالعنوان أو الموضوع">
                <button class="program-button program-button-secondary" type="submit">بحث</button>
                @if ($search !== '')
                    <a class="program-clear" href="{{ route('admin.learning-actions.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($learningActions->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">✓</span>
                <h3>{{ $search !== '' ? 'لا توجد إجراءات مطابقة' : 'لا توجد إجراءات تعليمية حتى الآن' }}</h3>
                <p>{{ $search !== '' ? 'جرّب البحث بكلمات أخرى.' : 'أضف أول إجراء تعليمي ليظهر في هذه القائمة.' }}</p>
                @if ($search === '')
                    <a class="program-button program-button-primary" href="{{ route('admin.learning-actions.create') }}">إضافة أول إجراء</a>
                @endif
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">العنوان</th>
                            <th scope="col">الموضوع</th>
                            <th scope="col">الوصف</th>
                            <th scope="col">الصورتان</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($learningActions as $learningAction)
                            <tr>
                                <td data-label="العنوان"><strong>{{ $learningAction->title }}</strong></td>
                                <td data-label="الموضوع"><span class="program-tag">{{ $learningAction->topic }}</span></td>
                                <td data-label="الوصف"><p class="program-description-cell">{{ $learningAction->description }}</p></td>
                                <td data-label="الصورتان">
                                    <div class="learning-action-thumbnails">
                                        @foreach ($learningAction->picture as $picture)
                                            <img src="{{ asset('storage/'.$picture) }}" alt="" loading="lazy">
                                        @endforeach
                                    </div>
                                </td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.learning-actions.edit', $learningAction) }}">تعديل</a>
                                        <form method="POST" action="{{ route('admin.learning-actions.destroy', $learningAction) }}" data-admin-confirm-form data-confirm-item="{{ $learningAction->title }}">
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
            <div class="program-pagination">{{ $learningActions->links() }}</div>
        @endif
    </section>
</div>
@endsection
