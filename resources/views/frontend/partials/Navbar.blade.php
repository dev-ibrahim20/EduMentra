<header class="site-header" id="siteHeader">
    <nav class="navbar navbar-expand-xl">
        <div class="container-fluid navbar-container">
            <a href="{{ route('home') }}" class="navbar-brand">
                <img src="{{ Vite::asset('resources/images/logo.png') }}" alt="EduMentra Logo">
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavigation"
                aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a href="{{ route('home') }}"
                            class="nav-link{{ request()->routeIs('home') ? ' active' : '' }}"
                            data-en="Home"
                            data-ar="الرئيسية"
                            data-zh="首页">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('frontend.about') }}"
                            class="nav-link{{ request()->routeIs('frontend.about') ? ' active' : '' }}"
                            data-en="About"
                            data-ar="من نحن"
                            data-zh="关于我们">
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('frontend.blogs') }}"
                            class="nav-link{{ request()->routeIs('frontend.blogs', 'frontend.blog-details', 'frontend.blogs.show') ? ' active' : '' }}"
                            data-en="Blogs"
                            data-ar="المدونة"
                            data-zh="博客">
                            Blogs
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a href="{{ route('home') }}#programs"
                            class="nav-link dropdown-toggle"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            data-en="Programs"
                            data-ar="البرامج"
                            data-zh="课程项目">
                            Programs
                        </a>

                        <ul class="dropdown-menu">
                            @forelse($programs as $program)
                            <li>
                                <a href="{{ route('frontend.program.show', ['program' => $program->id]) }}"
                                    class="dropdown-item"
                                    {{ $program->translationAttributes('name') }}>
                                    {{ $program->name }}
                                </a>
                            </li>
                            @empty
                            <li>
                                <span class="dropdown-item text-muted"
                                      data-en="No programs available"
                                      data-ar="لا توجد برامج متاحة"
                                      data-zh="没有可用的项目">
                                    No programs available
                                </span>
                            </li>
                            @endforelse
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('frontend.events') }}"
                            class="nav-link{{ request()->routeIs('frontend.events', 'frontend.event-details') ? ' active' : '' }}"
                            data-en="Events"
                            data-ar="الفعاليات"
                            data-zh="活动">
                            Events
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('frontend.instructors') }}"
                            class="nav-link{{ request()->routeIs('frontend.instructors', 'frontend.instructor-details', 'frontend.instructor.*') ? ' active' : '' }}"
                            data-en="Teachers"
                            data-ar="المعلمون"
                            data-zh="教师">
                            Teachers
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('frontend.contact') }}"
                            class="nav-link{{ request()->routeIs('frontend.contact') ? ' active' : '' }}"
                            data-en="Contact"
                            data-ar="تواصل معنا"
                            data-zh="联系我们">
                            Contact
                        </a>
                    </li>
                </ul>

                <div class="navbar-actions">
                    <div class="dropdown language-dropdown">
                        <button class="language-btn dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="fa-solid fa-globe"></i>
                            <span class="selected-language">EN</span>
                            <i class="fa-solid fa-chevron-down language-arrow"></i>
                        </button>

                        <ul class="dropdown-menu language-menu">
                            <li>
                                <button class="dropdown-item language-option active"
                                    data-lang="en" data-flag="🇬🇧">
                                    <span>EN</span>
                                    English
                                </button>
                            </li>

                            <li>
                                <button class="dropdown-item language-option"
                                    data-lang="ar" data-flag="🇪🇬">
                                    <span>AR</span>
                                    العربية
                                </button>
                            </li>

                            <li>
                                <button class="dropdown-item language-option"
                                    data-lang="zh" data-flag="🇨🇳">
                                    <span>ZH</span>
                                    中文
                                </button>
                            </li>
                        </ul>
                    </div>

                    <a href="{{ route('frontend.contact') }}" class="enroll-btn">
                        <span
                            data-en="Enroll Now"
                            data-ar="سجل الآن"
                            data-zh="立即报名">
                            Enroll Now
                        </span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
