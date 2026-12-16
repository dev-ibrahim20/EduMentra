@extends('admin.layouts.app')

@section('title', 'آراء العملاء | EduMentra')

@section('content')
<div class="dashboard-page reviews-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة المحتوى <span aria-hidden="true">/</span> آراء العملاء</p>
            <h1>آراء العملاء</h1>
            <p class="page-description">اجمع تجارب عملائك واعرض قصص نجاحهم بكل سهولة.</p>
        </div>
        <a class="review-button review-button-primary" href="{{ route('admin.customer-reviews.create') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
            إضافة رأي جديد
        </a>
    </section>

    @if (session('status'))
        <div class="review-alert" role="status">
            <span class="review-alert-icon" aria-hidden="true">✓</span>
            {{ session('status') }}
        </div>
    @endif

    <section class="reviews-overview" aria-label="ملخص آراء العملاء">
        <div class="reviews-overview-card reviews-overview-primary">
            <span class="reviews-overview-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"></path></svg>
            </span>
            <span class="reviews-overview-copy">
                <span>إجمالي الآراء</span>
                <strong>{{ number_format($reviews->total()) }}</strong>
            </span>
            <span class="reviews-overview-caption">تجربة موثّقة من عملائك</span>
        </div>
        <div class="reviews-overview-card">
            <span class="reviews-overview-icon reviews-overview-icon-soft" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 3v18M17 7H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            </span>
            <span class="reviews-overview-copy">
                <span>آراء هذه الصفحة</span>
                <strong>{{ number_format($reviews->count()) }}</strong>
            </span>
            <span class="reviews-overview-caption">من أصل {{ number_format($reviews->total()) }} رأي</span>
        </div>
        <div class="reviews-overview-note">
            <span class="reviews-note-mark" aria-hidden="true">“</span>
            <span><strong>صوت العميل يصنع الفرق</strong><small>شارك قصص النجاح التي تلهم عملاءك.</small></span>
        </div>
    </section>

    <section class="panel reviews-panel" aria-labelledby="reviews-list-title">
        <div class="reviews-toolbar">
            <div class="reviews-toolbar-title">
                <span class="reviews-title-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"></path></svg>
                </span>
                <span>
                    <h2 id="reviews-list-title">قائمة آراء العملاء</h2>
                    <p>إدارة ومراجعة جميع تجارب العملاء</p>
                </span>
            </div>
            <form class="review-search" method="GET" action="{{ route('admin.customer-reviews.index') }}">
                <label class="visually-hidden" for="review-search">ابحث في آراء العملاء</label>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                <input id="review-search" type="search" name="search" value="{{ $search }}" placeholder="ابحث بالاسم أو النظام">
                <button class="review-button review-button-secondary" type="submit">بحث</button>
                @if ($search !== '')
                    <a class="review-clear" href="{{ route('admin.customer-reviews.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($reviews->isEmpty())
            <div class="reviews-empty">
                <span class="reviews-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"></path></svg>
                </span>
                <h3>{{ $search !== '' ? 'لم نعثر على نتائج' : 'لا توجد آراء حتى الآن' }}</h3>
                <p>{{ $search !== '' ? 'تأكد من كتابة الاسم أو النظام بشكل صحيح، أو جرّب كلمة أخرى.' : 'ابدأ بإضافة أول رأي وشارك قصص نجاح عملائك.' }}</p>
                @if ($search === '')
                    <a class="review-button review-button-primary" href="{{ route('admin.customer-reviews.create') }}">إضافة أول رأي</a>
                @endif
            </div>
        @else
            <div class="reviews-table-scroll">
                <table class="reviews-table">
                    <thead>
                        <tr>
                            <th scope="col">العميل</th>
                            <th scope="col">النظام المستخدم</th>
                            <th scope="col">رأي العميل</th>
                            <th scope="col">تاريخ الإضافة</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reviews as $review)
                            <tr>
                                <td data-label="العميل">
                                    <div class="review-customer">
                                        @if ($review->image_path)
                                            <a class="review-avatar-link" href="{{ url('storage/'.$review->image_path) }}" target="_blank" rel="noopener noreferrer" aria-label="فتح صورة {{ $review->name }} بالحجم الكامل">
                                                <img class="review-avatar" src="{{ url('storage/'.$review->image_path) }}" alt="صورة {{ $review->name }}" loading="lazy">
                                            </a>
                                        @else
                                            <span class="review-avatar review-avatar-placeholder" aria-hidden="true">{{ mb_substr($review->name, 0, 1) }}</span>
                                        @endif
                                        <span class="review-customer-copy">
                                            <strong>{{ $review->name }}</strong>
                                            <small>عميل</small>
                                        </span>
                                    </div>
                                </td>
                                <td data-label="النظام المستخدم"><span class="review-system"><i aria-hidden="true"></i>{{ $review->system_type }}</span></td>
                                <td data-label="رأي العميل">
                                    <div class="review-comment-cell">
                                        <span class="review-quote-mark" aria-hidden="true">“</span>
                                        <p class="review-comment">{{ $review->comment }}</p>
                                    </div>
                                </td>
                                <td class="review-date-cell" data-label="تاريخ الإضافة">
                                    <time class="review-date" datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->format('Y/m/d') }}</time>
                                    <small>{{ $review->created_at->format('H:i') }}</small>
                                </td>
                                <td data-label="إجراءات">
                                    <div class="review-actions">
                                        <a class="review-action review-action-edit" href="{{ route('admin.customer-reviews.edit', $review) }}" aria-label="تعديل رأي {{ $review->name }}" title="تعديل">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m16 4 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z"></path></svg>
                                            <span>تعديل</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.customer-reviews.destroy', $review) }}" data-admin-confirm-form data-confirm-item="{{ $review->name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="review-action review-action-delete" type="submit" aria-label="حذف رأي {{ $review->name }}" title="حذف">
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

            <div class="reviews-pagination">
                <span>عرض {{ number_format($reviews->firstItem()) }}–{{ number_format($reviews->lastItem()) }} من {{ number_format($reviews->total()) }}</span>
                {{ $reviews->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
