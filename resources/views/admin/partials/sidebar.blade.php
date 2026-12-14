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
            <a class="sidebar-link is-active" href="{{ route('admin.dashboard') }}#overview" aria-current="page">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1.5"></rect><rect x="13" y="3" width="8" height="5" rx="1.5"></rect><rect x="13" y="10" width="8" height="11" rx="1.5"></rect><rect x="3" y="13" width="8" height="8" rx="1.5"></rect></svg>
                <span>نظرة عامة</span>
            </a>
            <a class="sidebar-link" href="{{ route('admin.dashboard') }}#students">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="10" cy="7" r="4"></circle><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <span>الطلاب</span>
                <span class="nav-count">12</span>
            </a>
            <a class="sidebar-link" href="{{ route('admin.dashboard') }}#courses">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"></path><path d="M8 7h8m-8 4h8"></path></svg>
                <span>الدورات</span>
            </a>
            <a class="sidebar-link" href="{{ route('admin.dashboard') }}#attendance">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 10h18m-12 5 2 2 4-4"></path></svg>
                <span>الحضور</span>
            </a>
            <a class="sidebar-link" href="{{ route('admin.dashboard') }}#reports">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18"></path><path d="m19 9-5 5-4-4-5 5"></path><path d="M15 9h4v4"></path></svg>
                <span>التقارير</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-bottom">
        <div class="support-box">
            <span class="support-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 18h.01M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3"></path><circle cx="12" cy="12" r="9"></circle></svg>
            </span>
            <strong>تحتاج إلى مساعدة؟</strong>
            <span>فريقنا جاهز لمساعدتك</span>
            <a href="mailto:support@edumentra.com">تواصل مع الدعم</a>
        </div>
        <span class="sidebar-version">EduMentra <span>•</span> لوحة الإدارة</span>
    </div>
</aside>
