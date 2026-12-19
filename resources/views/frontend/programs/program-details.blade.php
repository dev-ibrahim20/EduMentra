<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $program->name }} | EduMentra</title>

    <meta name="description" content="{{ $program->description }}">

    <meta name="robots" content="index, follow">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $program->name }} | EduMentra">
    <meta property="og:description" content="{{ $program->description }}">
    <meta property="og:url" content="{{ route('frontend.program.show', ['program' => $program->id]) }}">
    <meta property="og:image" content="{{ $program->picture ? asset('storage/'.$program->picture) : asset('images/logo.png') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $program->name }} | EduMentra">
    <meta name="twitter:description" content="{{ $program->description }}">
    <meta name="twitter:image" content="{{ $program->picture ? asset('storage/'.$program->picture) : asset('images/logo.png') }}">

    @include('frontend.partials.assets')

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        .onsite-feature-card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .onsite-feature-card-link:hover .onsite-feature-card {
            transform: translateY(-5px);
        }
    </style>

</head>

<body>
    @include('frontend.partials.Navbar')

    <main>
        <section class="online-hero" id="programHero" aria-labelledby="programHeroTitle">
            <div class="online-hero-bg" aria-hidden="true"></div>
            <div class="online-hero-overlay" aria-hidden="true"></div>
            <div class="online-hero-pattern" aria-hidden="true"></div>

            <div class="container">
                <div class="online-hero-content">
                    <nav class="online-hero-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}" data-en="Home" data-ar="الرئيسية" data-zh="首页">Home</a>
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        <a href="{{ route('home') }}#programs" data-en="Programs" data-ar="البرامج" data-zh="课程项目">Programs</a>
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        <span aria-current="page">{{ $program->name }}</span>
                    </nav>

                    <div class="online-hero-eyebrow">
                        <span aria-hidden="true"></span>
                        <p data-en="LEARN WITH EDUMENTRA" data-ar="تعلم مع إديو منترا" data-zh="在 EduMentra 学习">
                            LEARN WITH EDUMENTRA
                        </p>
                    </div>

                    <h1 id="programHeroTitle">{{ $program->name }}</h1>

                    <p class="online-hero-description">{{ $program->description }}</p>

                    <div class="online-hero-actions">
                        <a href="{{ route('frontend.courses') }}" class="online-hero-primary-btn">
                            <span data-en="Explore Courses" data-ar="استكشف الدورات" data-zh="探索课程">Explore Courses</span>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('frontend.contact') }}" class="online-hero-secondary-btn">
                            <span data-en="Contact Us" data-ar="تواصل معنا" data-zh="联系我们">Contact Us</span>
                            <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <div class="online-hero-bottom">
                    <div class="online-hero-bottom-label">
                        <span class="online-hero-bottom-dot" aria-hidden="true"></span>
                        <span data-en="PROGRAM DETAILS" data-ar="تفاصيل البرنامج" data-zh="项目详情">PROGRAM DETAILS</span>
                    </div>
                    <div class="online-hero-scroll">
                        <span data-en="SCROLL TO EXPLORE" data-ar="اكتشف المزيد" data-zh="向下探索">SCROLL TO EXPLORE</span>
                        <i class="fas fa-arrow-down" aria-hidden="true"></i>
                    </div>
                </div>
            </div>

            <div class="online-hero-side-text" aria-hidden="true">EDUMENTRA · LEARN AND GROW</div>
        </section>

        @if($program->programDetails->isNotEmpty())
        <section class="onsite-features-section" id="programDetails" aria-labelledby="programDetailsTitle">
            <div class="container">
                <div class="onsite-features-heading">
                    <div class="onsite-features-eyebrow">
                        <span aria-hidden="true"></span>
                        <p data-en="AVAILABLE COURSES" data-ar="الدورات المتاحة" data-zh="可用课程">AVAILABLE COURSES</p>
                        <span aria-hidden="true"></span>
                    </div>
                    <h2 id="programDetailsTitle" data-en="Course Details" data-ar="تفاصيل الدورات" data-zh="课程详情">Course Details</h2>
                </div>

                <div class="onsite-features-grid">
                    @foreach($program->programDetails as $detail)
                    <a href="{{ route('frontend.course.show', ['course' => $detail->id]) }}" class="onsite-feature-card-link">
                        <article class="onsite-feature-card">
                            <div class="onsite-feature-image" aria-hidden="true"></div>
                            <div class="onsite-feature-overlay" aria-hidden="true"></div>
                            <div class="onsite-feature-top">
                                <div class="onsite-feature-icon">
                                    <i class="fas fa-book" aria-hidden="true"></i>
                                </div>
                                <span class="onsite-feature-number" aria-hidden="true">{{ $loop->iteration }}</span>
                            </div>
                            <div class="onsite-feature-content">
                                <h3>{{ $detail->course_instructor }}</h3>
                                <p><strong data-en="Duration" data-ar="المدة" data-zh="时长">Duration</strong>: {{ $detail->programming_duration }} {{ $detail->duration_unit }}</p>
                                <p><strong data-en="Levels" data-ar="المستويات" data-zh="级别">Levels</strong>: {{ $detail->number_of_levels }}</p>
                                <p><strong data-en="Price" data-ar="السعر" data-zh="价格">Price</strong>: ${{ $detail->course_price }}</p>
                                <p>{{ \Illuminate\Support\Str::limit($detail->second_description, 200) }}</p>
                            </div>
                        </article>
                    </a>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <section class="teachers-action-section" id="contactSection">
            <div class="container">
                <div class="teachers-action-wrapper">
                    <div class="teachers-action-content">
                        <div class="teachers-action-eyebrow">
                            <span></span>
                            <p data-en="GET STARTED" data-ar="ابدأ الآن" data-zh="立即开始">GET STARTED</p>
                        </div>
                        <h2 data-en="Ready to Start Learning?" data-ar="هل أنت مستعد للبدء في التعلم؟" data-zh="准备好开始学习了吗？">Ready to Start Learning?</h2>
                        <p data-en="Contact our team to learn more about this program and how we can help you achieve your learning goals." data-ar="تواصل مع فريقنا لمعرفة المزيد عن هذا البرنامج وكيف يمكننا مساعدتك في تحقيق أهدافك التعليمية." data-zh="联系我们的团队，了解更多关于该课程的信息，以及我们如何帮助您实现学习目标。">
                            Contact our team to learn more about this program and how we can help you achieve your learning goals.
                        </p>
                        <a href="{{ route('frontend.contact') }}" class="teachers-action-btn">
                            <span data-en="Contact Us Now" data-ar="تواصل معنا الآن" data-zh="立即联系我们">Contact Us Now</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('frontend.partials.Footer')

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>
