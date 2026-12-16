@extends('admin.layouts.app')

@section('title', 'السوشيال ميديا | EduMentra')

@section('content')
<div class="dashboard-page social-media-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة المحتوى <span aria-hidden="true">/</span> السوشيال ميديا</p>
            <h1>روابط السوشيال ميديا</h1>
            <p class="page-description">أدر روابط حساباتك، وتحكم في ترتيبها وحالة ظهورها.</p>
        </div>
        <a class="social-button social-button-primary" href="{{ route('admin.social-media-links.create') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
            إضافة رابط جديد
        </a>
    </section>

    @if (session('status'))
        <div class="social-alert" role="status">
            <span aria-hidden="true">✓</span>
            {{ session('status') }}
        </div>
    @endif

    <section class="social-overview" aria-label="ملخص روابط السوشيال ميديا">
        <article class="social-stat-card social-stat-total">
            <span class="social-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18m-9-9a15 15 0 0 1 0 18m0-18a15 15 0 0 0 0 18"></path></svg>
            </span>
            <span class="social-stat-copy"><span>إجمالي الروابط</span><strong>{{ number_format($totalCount) }}</strong></span>
            <small>جميع الحسابات المسجلة</small>
        </article>
        <article class="social-stat-card">
            <span class="social-stat-icon social-stat-icon-active" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"></path><circle cx="12" cy="12" r="9"></circle></svg>
            </span>
            <span class="social-stat-copy"><span>روابط مفعّلة</span><strong>{{ number_format($activeCount) }}</strong></span>
            <small>جاهزة للعرض عند الحاجة</small>
        </article>
        <article class="social-stat-card">
            <span class="social-stat-icon social-stat-icon-inactive" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M8 8l8 8m0-8-8 8"></path><circle cx="12" cy="12" r="9"></circle></svg>
            </span>
            <span class="social-stat-copy"><span>روابط مخفية</span><strong>{{ number_format($inactiveCount) }}</strong></span>
            <small>محفوظة بدون عرض</small>
        </article>
        <aside class="social-stat-note">
            <span class="social-note-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.1 0l3-3A5 5 0 0 0 13 2.9l-1.7 1.7"></path><path d="M14 11a5 5 0 0 0-7.1 0l-3 3A5 5 0 0 0 11 21.1l1.7-1.7"></path></svg>
            </span>
            <span><strong>روابطك في مكان واحد</strong><small>إدارة الترتيب والتفعيل تتم من هنا. مكان عرض الروابط تحدده لاحقًا.</small></span>
        </aside>
    </section>

    <section class="panel social-panel" aria-labelledby="social-list-heading">
        <div class="social-toolbar">
            <div class="social-toolbar-title">
                <span class="social-heading-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.1 0l3-3A5 5 0 0 0 13 2.9l-1.7 1.7"></path><path d="M14 11a5 5 0 0 0-7.1 0l-3 3A5 5 0 0 0 11 21.1l1.7-1.7"></path></svg>
                </span>
                <span><h2 id="social-list-heading">الحسابات المسجلة</h2><p>رتب روابطك بالطريقة التي تناسبك</p></span>
            </div>

            <form class="social-filters" method="GET" action="{{ route('admin.social-media-links.index') }}">
                <label class="social-search">
                    <span class="visually-hidden">ابحث باسم المنصة أو الرابط</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                    <input type="search" name="search" value="{{ $search }}" placeholder="ابحث عن منصة أو رابط">
                </label>
                <label class="visually-hidden" for="social-status-filter">تصفية حسب الحالة</label>
                <select id="social-status-filter" name="status">
                    <option value="">كل الحالات</option>
                    <option value="active" @selected($status === 'active')>مفعّلة</option>
                    <option value="inactive" @selected($status === 'inactive')>مخفية</option>
                </select>
                <button class="social-button social-button-filter" type="submit">تصفية</button>
                @if ($search !== '' || in_array($status, ['active', 'inactive'], true))
                    <a class="social-filter-clear" href="{{ route('admin.social-media-links.index') }}">مسح</a>
                @endif
            </form>
        </div>

        @if ($links->isEmpty())
            <div class="social-empty">
                <span class="social-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M10 13a5 5 0 0 0 7.1 0l3-3A5 5 0 0 0 13 2.9l-1.7 1.7"></path><path d="M14 11a5 5 0 0 0-7.1 0l-3 3A5 5 0 0 0 11 21.1l1.7-1.7"></path></svg>
                </span>
                <h3>{{ $search !== '' || in_array($status, ['active', 'inactive'], true) ? 'لا توجد روابط مطابقة' : 'لم تضف أي روابط بعد' }}</h3>
                <p>{{ $search !== '' || in_array($status, ['active', 'inactive'], true) ? 'غيّر كلمات البحث أو خيارات التصفية وحاول مرة أخرى.' : 'أضف حساباتك لتكون جاهزة للعرض في المكان الذي تختاره.' }}</p>
                @if ($search === '' && ! in_array($status, ['active', 'inactive'], true))
                    <a class="social-button social-button-primary" href="{{ route('admin.social-media-links.create') }}">إضافة أول رابط</a>
                @endif
            </div>
        @else
            <div class="social-table-wrap">
                <table class="social-table">
                    <thead>
                        <tr>
                            <th scope="col">المنصة</th>
                            <th scope="col">رابط الحساب</th>
                            <th scope="col">ترتيب العرض</th>
                            <th scope="col">الحالة</th>
                            <th scope="col"><span class="visually-hidden">الإجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($links as $link)
                            <tr>
                                <td data-label="المنصة">
                                    <div class="social-platform">
                                        <span class="social-platform-mark" aria-hidden="true">
                                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18m-9-9a15 15 0 0 1 0 18m0-18a15 15 0 0 0 0 18"></path></svg>
                                        </span>
                                        <strong>{{ $link->platform }}</strong>
                                    </div>
                                </td>
                                <td data-label="رابط الحساب">
                                    <a class="social-url" href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" dir="ltr" title="{{ $link->url }}">
                                        {{ $link->url }}
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4h6v6m-11 5L20 4"></path><path d="M18 13v6a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h6"></path></svg>
                                    </a>
                                </td>
                                <td data-label="ترتيب العرض"><span class="social-order">{{ number_format($link->sort_order) }}</span></td>
                                <td data-label="الحالة">
                                    @if ($link->is_active)
                                        <span class="social-status social-status-active"><i aria-hidden="true"></i>مفعّل</span>
                                    @else
                                        <span class="social-status social-status-inactive"><i aria-hidden="true"></i>مخفي</span>
                                    @endif
                                </td>
                                <td data-label="إجراءات">
                                    <div class="social-actions">
                                        <a class="social-action social-action-edit" href="{{ route('admin.social-media-links.edit', $link) }}" aria-label="تعديل {{ $link->platform }}" title="تعديل">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m16 4 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z"></path></svg>
                                            <span>تعديل</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.social-media-links.destroy', $link) }}" data-admin-confirm-form data-confirm-item="{{ $link->platform }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="social-action social-action-delete" type="submit" aria-label="حذف {{ $link->platform }}" title="حذف">
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"></path></svg>
                                                <span>حذف</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="social-pagination">
                <span>عرض {{ number_format($links->firstItem()) }}–{{ number_format($links->lastItem()) }} من {{ number_format($links->total()) }}</span>
                {{ $links->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
