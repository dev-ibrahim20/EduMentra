<header class="topbar">
    <div class="topbar-context">
        <span>مساحة العمل</span>
        <strong>لوحة الإدارة</strong>
    </div>

    <div class="topbar-actions">
        <label class="search-box">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
            <span class="visually-hidden">البحث في المنصة</span>
            <input type="search" placeholder="ابحث عن طالب أو دورة" data-admin-search>
            <kbd>⌘ K</kbd>
        </label>

        <button class="icon-button notification-button" type="button" aria-label="الإشعارات، 3 جديدة">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M10 21h4"></path></svg>
            <span></span>
        </button>

        <div class="topbar-user">
            <span class="avatar avatar-admin">م</span>
            <span class="topbar-user-copy"><strong>مدير المنصة</strong><small>إدارة النظام</small></span>
            <svg class="chevron-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5"></path></svg>
        </div>

        <form class="logout-form" method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="icon-button logout-button" type="submit" aria-label="تسجيل الخروج" title="تسجيل الخروج">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5"></path><path d="M15 12H3"></path><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path></svg>
            </button>
        </form>
    </div>
</header>
