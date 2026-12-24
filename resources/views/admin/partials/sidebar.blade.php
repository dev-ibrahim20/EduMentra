<aside class="sidebar" aria-label="القائمة الرئيسية">
    <a class="brand" href="{{ route('admin.dashboard') }}" aria-label="EduMentra، لوحة التحكم">
        <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M3 5.5A2.5 2.5 0 0 1 5.5 3H12v17H5.5A2.5 2.5 0 0 0 3 22.5z"></path><path d="M21 5.5A2.5 2.5 0 0 0 18.5 3H12v17h6.5a2.5 2.5 0 0 1 2.5 2.5z"></path><path d="M7 7h2M7 11h2m6-4h2m-2 4h2"></path></svg>
        </span>
        <span class="brand-copy">EduMentra<small>إدارة التعليم</small></span>
    </a>

    <div class="sidebar-navigation">
        <p class="sidebar-label">القائمة الرئيسية</p>
        <nav class="sidebar-links">
            <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}#overview" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1.5"></rect><rect x="13" y="3" width="8" height="5" rx="1.5"></rect><rect x="13" y="10" width="8" height="11" rx="1.5"></rect><rect x="3" y="13" width="8" height="8" rx="1.5"></rect></svg>
                <span>نظرة عامة</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.traffic') ? 'is-active' : '' }}" href="{{ route('admin.traffic') }}" @if (request()->routeIs('admin.traffic')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18"></path><path d="m19 9-5 5-4-4-5 5"></path><path d="M15 9h4v4"></path></svg>
                <span>أداء الموقع</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.visits.*') ? 'is-active' : '' }}" href="{{ route('admin.visits.index') }}" @if (request()->routeIs('admin.visits.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="19" r="2"></circle><circle cx="18" cy="5" r="2"></circle><path d="M8 19h8.5a3.5 3.5 0 0 0 0-7h-9a3.5 3.5 0 0 1 0-7H16"></path></svg>
                <span>رحلات الزوار</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.programs.*') ? 'is-active' : '' }}" href="{{ route('admin.programs.index') }}" @if (request()->routeIs('admin.programs.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"></path><path d="M8 7h8m-8 4h8"></path></svg>
                <span>البرامج</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.blogs.*') ? 'is-active' : '' }}" href="{{ route('admin.blogs.index') }}" @if (request()->routeIs('admin.blogs.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v18H6.5A2.5 2.5 0 0 1 4 18.5z"></path><path d="M8 8h8m-8 4h8m-8 4h5"></path></svg>
                <span>المدونات</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.program-features.*') ? 'is-active' : '' }}" href="{{ route('admin.program-features.index') }}" @if (request()->routeIs('admin.program-features.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.7 5.6 6.1.8-4.5 4.2 1.1 6.1L12 16.8l-5.4 2.9 1.1-6.1-4.5-4.2 6.1-.8z"></path></svg>
                <span>مميزات البرامج</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.courses.*') ? 'is-active' : '' }}" href="{{ route('admin.courses.index') }}" @if (request()->routeIs('admin.courses.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v17H7.5A2.5 2.5 0 0 0 5 21.5z"></path><path d="M5 5h12m-9 4h8m-8 4h6"></path><circle cx="5" cy="21" r="1"></circle></svg>
                <span>الكورسات</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.offers.*') ? 'is-active' : '' }}" href="{{ route('admin.offers.index') }}" @if (request()->routeIs('admin.offers.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8Z"></path><circle cx="7.5" cy="7.5" r="1"></circle></svg>
                <span>العروض</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.events.*') ? 'is-active' : '' }}" href="{{ route('admin.events.index') }}" @if (request()->routeIs('admin.events.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18m3 5h.01"></path></svg>
                <span>الفعاليات</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.event-registrations.*') ? 'is-active' : '' }}" href="{{ route('admin.event-registrations.index') }}" @if (request()->routeIs('admin.event-registrations.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="10" cy="7" r="4"></circle><path d="M20 8v6m-3-3h6"></path></svg>
                <span>تسجيلات الفعاليات</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.course-applications.*') ? 'is-active' : '' }}" href="{{ route('admin.course-applications.index') }}" @if (request()->routeIs('admin.course-applications.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="10" cy="7" r="4"></circle><path d="M20 8v6m-3-3h6"></path></svg>
                <span>طلبات الكورسات</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.contacts.*') ? 'is-active' : '' }}" href="{{ route('admin.contacts.index') }}" @if (request()->routeIs('admin.contacts.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6M7 10l-2 2m12-2 2 2"></path></svg>
                <span>رسائل التواصل</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.learning-actions.*') ? 'is-active' : '' }}" href="{{ route('admin.learning-actions.index') }}" @if (request()->routeIs('admin.learning-actions.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v3m0 12v3M3 12h3m12 0h3"></path><circle cx="12" cy="12" r="7"></circle><path d="m9 12 2 2 4-4"></path></svg>
                <span>الإجراءات التعليمية</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.instructors.*') ? 'is-active' : '' }}" href="{{ route('admin.instructors.index') }}" @if (request()->routeIs('admin.instructors.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"></circle><path d="M4 21a8 8 0 0 1 16 0M19 8v6m-3-3h6"></path></svg>
                <span>المدربون</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.site-settings.*') ? 'is-active' : '' }}" href="{{ route('admin.site-settings.edit') }}" @if (request()->routeIs('admin.site-settings.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"></circle><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.7-1.4-2.4L7.3 15a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.7-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1-.1 2Z"></path></svg>
                <span>إعدادات الموقع</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.customer-reviews.*') ? 'is-active' : '' }}" href="{{ route('admin.customer-reviews.index') }}" @if (request()->routeIs('admin.customer-reviews.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"></path><path d="M8 11h.01M12 11h.01M16 11h.01"></path></svg>
                <span>آراء العملاء</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('admin.social-media-links.*') ? 'is-active' : '' }}" href="{{ route('admin.social-media-links.index') }}" @if (request()->routeIs('admin.social-media-links.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M8 12h8m-3-3 3 3-3 3"></path></svg>
                <span>السوشيال ميديا</span>
            </a>
            <!-- <a class="sidebar-link" href="{{ route('admin.dashboard') }}#students">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="10" cy="7" r="4"></circle><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <span>الطلاب</span>
                <span class="nav-count">12</span>
            </a> -->

            <!-- <a class="sidebar-link" href="{{ route('admin.dashboard') }}#attendance">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18m-12 5 2 2 4-4"></path></svg>
                <span>الحضور</span>
            </a>
            <a class="sidebar-link" href="{{ route('admin.dashboard') }}#reports">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18"></path><path d="m19 9-5 5-4-4-5 5"></path><path d="M15 9h4v4"></path></svg>
                <span>التقارير</span>
            </a> -->
        </nav>
    </div>
</aside>
