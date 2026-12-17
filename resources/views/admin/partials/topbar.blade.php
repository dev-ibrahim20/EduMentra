<header class="topbar">
    <div class="topbar-context">
        <span>مساحة العمل</span>
        <strong>لوحة الإدارة</strong>
    </div>

    <div class="topbar-actions">
        <form class="search-box" action="{{ route('admin.course-applications.index') }}" method="GET" role="search" data-admin-global-search>
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
            <label class="visually-hidden" for="admin-global-search-input">البحث في المنصة</label>
            <input id="admin-global-search-input" name="search" type="search" placeholder="ابحث في المنصة" autocomplete="off" data-admin-search>
            <kbd>⌘ K</kbd>
        </form>

        <div class="topbar-popover">
            <button class="icon-button notification-button" type="button" aria-label="الإشعارات، {{ $topbarNotificationCount }} جديدة" aria-expanded="false" aria-controls="topbar-notifications" data-topbar-notifications-toggle>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M10 21h4"></path></svg>
                @if ($topbarNotificationCount > 0)
                    <span aria-hidden="true"></span>
                @endif
            </button>
            <section class="topbar-menu notifications-menu" id="topbar-notifications" aria-label="الإشعارات" data-topbar-notifications-menu hidden>
                <div class="topbar-menu-heading">
                    <strong>الإشعارات</strong>
                    <span>{{ $topbarNotificationCount }} خلال 7 أيام</span>
                </div>
                <a href="{{ route('admin.course-applications.index') }}">
                    <span class="topbar-menu-icon">ط</span>
                    <span><strong>طلبات الكورسات الجديدة</strong><small>{{ $topbarRecentApplicationsCount }} طلبًا جديدًا</small></span>
                </a>
                <a href="{{ route('admin.event-registrations.index') }}">
                    <span class="topbar-menu-icon">ف</span>
                    <span><strong>تسجيلات الفعاليات</strong><small>{{ $topbarRecentRegistrationsCount }} تسجيلًا جديدًا</small></span>
                </a>
                <a href="{{ route('admin.contacts.index') }}">
                    <span class="topbar-menu-icon">ر</span>
                    <span><strong>رسائل التواصل</strong><small>{{ $topbarRecentContactsCount }} رسالة جديدة</small></span>
                </a>
            </section>
        </div>

        <div class="topbar-popover topbar-user-popover">
            @php
                $adminName = auth()->user()->name ?: 'مدير المنصة';
                $adminInitial = mb_substr(trim($adminName), 0, 1, 'UTF-8') ?: 'م';
            @endphp
            <button class="topbar-user" type="button" aria-label="قائمة حساب {{ $adminName }}" aria-expanded="false" aria-controls="topbar-account-menu" data-topbar-user-toggle>
                <span class="avatar avatar-admin">{{ $adminInitial }}</span>
                <span class="topbar-user-copy"><strong>{{ $adminName }}</strong><small>{{ auth()->user()->email }}</small></span>
                <svg class="chevron-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5"></path></svg>
            </button>
            <section class="topbar-menu account-menu" id="topbar-account-menu" aria-label="قائمة الحساب" data-topbar-user-menu hidden>
                <a href="{{ route('admin.site-settings.edit') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"></circle><path d="M19 12a7 7 0 0 0-.1-1l2-1.5-2-3.4-2.4 1a7 7 0 0 0-1.7-1L14.5 3h-5l-.4 3.1a7 7 0 0 0-1.7 1L5 6.1l-2 3.4 2 1.5a7 7 0 0 0 0 2l-2 1.5 2 3.4 2.4-1a7 7 0 0 0 1.7 1l.4 3.1h5l.4-3.1a7 7 0 0 0 1.7-1l2.4 1 2-3.4-2-1.5a7 7 0 0 0 .1-1Z"></path></svg>
                    <span>إعدادات الموقع</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5"></path><path d="M15 12H3"></path><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"></path></svg>
                        <span>تسجيل الخروج</span>
                    </button>
                </form>
            </section>
        </div>
    </div>
</header>
