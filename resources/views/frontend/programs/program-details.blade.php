@php
    $programPicture = $program->picture
        ? asset('storage/'.$program->picture)
        : Vite::asset('resources/images/program-1.jpg');

    $programFeatures = $program->programDetails
        ->flatMap(fn ($course) => $course->translatedListItems('features'))
        ->filter(fn (array $feature): bool => filled($feature['en']))
        ->unique('en')
        ->take(3)
        ->values();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $program->name }} | EduMentra</title>

    <meta name="description" content="{{ \Illuminate\Support\Str::limit($program->description, 160) }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="theme-color" content="#06372F">

    <link rel="canonical" href="{{ route('frontend.program.show', ['program' => $program->id]) }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="EduMentra Learning Centre">
    <meta property="og:title" content="{{ $program->name }} | EduMentra">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($program->description, 160) }}">
    <meta property="og:url" content="{{ route('frontend.program.show', ['program' => $program->id]) }}">
    <meta property="og:image" content="{{ $programPicture }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $program->name }} | EduMentra">
    <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit($program->description, 160) }}">
    <meta name="twitter:image" content="{{ $programPicture }}">

    <link rel="icon" type="image/png" href="{{ Vite::asset('resources/images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ Vite::asset('resources/images/logo.png') }}">

    @include('frontend.partials.assets')

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

</head>

<body>
    @include('frontend.partials.Navbar')

    <main>

        {{-- Hero --}}
        <section class="online-hero" id="programHero" aria-labelledby="programHeroTitle">

            <div class="online-hero-bg" aria-hidden="true"
                 @if($program->picture) style="background-image: url('{{ $programPicture }}');" @endif></div>
            <div class="online-hero-overlay" aria-hidden="true"></div>
            <div class="online-hero-pattern" aria-hidden="true"></div>

            <div class="container">

                <div class="online-hero-content">

                    <nav class="online-hero-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}" data-en="Home" data-ar="الرئيسية" data-zh="首页">Home</a>
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        <a href="{{ route('home') }}#programs" data-en="Programs" data-ar="البرامج" data-zh="课程项目">Programs</a>
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        <span aria-current="page" {{ $program->translationAttributes('name') }}>{{ $program->name }}</span>
                    </nav>

                    <div class="onsite-hero-eyebrow">
                        <span aria-hidden="true"></span>
                        <p {{ $program->translationAttributes('tag') }}>{{ $program->tag }}</p>
                    </div>

                    <h1 id="programHeroTitle" {{ $program->translationAttributes('name') }}>{{ $program->name }}</h1>

                    <p class="online-hero-description" {{ $program->translationAttributes('description') }}>{{ $program->description }}</p>

                    <div class="online-hero-actions">
                        <a href="{{ route('frontend.program.courses', ['program' => $program->id]) }}" class="online-hero-primary-btn">
                            <span data-en="Explore Program Courses" data-ar="استكشف دورات البرنامج" data-zh="探索课程">Explore Program Courses</span>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('frontend.contact') }}" class="online-hero-secondary-btn">
                            <span data-en="Talk to Our Team" data-ar="تواصل مع فريقنا" data-zh="联系我们的团队">Talk to Our Team</span>
                            <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        </a>
                    </div>

                </div>

                <div class="online-hero-bottom">
                    <div class="online-hero-bottom-label">
                        <span class="online-hero-bottom-dot" aria-hidden="true"></span>
                        <span>
                            {{ $program->programDetails->count() }}
                            <span data-en="COURSES AVAILABLE" data-ar="دورات متاحة" data-zh="门课程">COURSES AVAILABLE</span>
                        </span>
                    </div>
                    <div class="online-hero-scroll">
                        <span data-en="SCROLL TO EXPLORE" data-ar="اكتشف المزيد" data-zh="向下探索">SCROLL TO EXPLORE</span>
                        <i class="fas fa-arrow-down" aria-hidden="true"></i>
                    </div>
                </div>

            </div>

            <div class="online-hero-side-text" aria-hidden="true">EDUMENTRA · LEARN AND GROW</div>
        </section>

        {{-- About the program --}}
        <section class="onsite-lesson-section" id="programAbout" aria-labelledby="programAboutTitle">
            <div class="container">
                <div class="onsite-lesson-layout">

                    <div class="onsite-lesson-content">

                        <div class="onsite-lesson-eyebrow">
                            <span aria-hidden="true"></span>
                            <p data-en="ABOUT THE PROGRAM" data-ar="عن البرنامج" data-zh="关于课程项目">ABOUT THE PROGRAM</p>
                        </div>

                        <h2 id="programAboutTitle" {{ $program->translationAttributes('name') }}>{{ $program->name }}</h2>

                        <p class="online-learning-description" {{ $program->translationAttributes('description') }}>{{ $program->description }}</p>

                        @if($programFeatures->isNotEmpty())
                        <div class="onsite-lesson-steps">
                            @foreach($programFeatures as $feature)
                            <div class="onsite-lesson-step">
                                <div class="onsite-step-number" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                                <div class="onsite-step-content">
                                    <h3 {{ \App\Models\ProgramDetail::translationDataAttributes($feature) }}>{{ $feature['en'] }}</h3>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <a href="{{ route('frontend.program.courses', ['program' => $program->id]) }}" class="onsite-lesson-btn">
                            <span data-en="View Program Courses" data-ar="عرض دورات البرنامج" data-zh="查看课程">View Program Courses</span>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>

                    </div>

                    <div class="onsite-lesson-visual">
                        <div class="onsite-lesson-image-main">
                            <img src="{{ $programPicture }}" alt="{{ $program->name }}" loading="lazy" decoding="async" width="700" height="850">
                        </div>

                        <div class="onsite-lesson-image-accent">
                            <img src="{{ Vite::asset('resources/images/onsite-7.jpg') }}" alt="" loading="lazy" decoding="async" width="450" height="550">
                        </div>

                        <div class="onsite-lesson-floating-card">
                            <div class="onsite-floating-icon">
                                <i class="fas fa-graduation-cap" aria-hidden="true"></i>
                            </div>
                            <div>
                                <strong data-en="Learn by Doing" data-ar="تعلّم بالممارسة" data-zh="在实践中学习">Learn by Doing</strong>
                                <span data-en="Learn. Practise. Progress." data-ar="تعلّم. مارس. تقدّم." data-zh="学习 · 练习 · 进步">Learn. Practise. Progress.</span>
                            </div>
                        </div>

                        <div class="onsite-lesson-decoration" aria-hidden="true"></div>
                    </div>

                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="courses-cta-section unified-cta" aria-labelledby="unifiedCtaTitle">
            <div class="container">
                <div class="courses-cta-wrapper">

                    <div class="courses-cta-content">
                        <span class="courses-cta-eyebrow" data-en="LEARN · CONNECT · GROW" data-ar="تعلّم · تواصل · تطوّر" data-zh="学习 · 连接 · 成长">LEARN · CONNECT · GROW</span>

                        <h2 id="unifiedCtaTitle"
                            data-en="Ready to Start Learning?"
                            data-ar="هل أنت مستعد للبدء في التعلم؟"
                            data-zh="准备好开始学习了吗？">
                            Ready to Start Learning?
                        </h2>

                        <p data-en="Contact our team to learn more about this program and how we can help you achieve your learning goals."
                           data-ar="تواصل مع فريقنا لمعرفة المزيد عن هذا البرنامج وكيف يمكننا مساعدتك في تحقيق أهدافك التعليمية."
                           data-zh="联系我们的团队，了解更多关于该课程的信息，以及我们如何帮助您实现学习目标。">
                            Contact our team to learn more about this program and how we can help you achieve your learning goals.
                        </p>

                        <a href="{{ route('frontend.contact') }}" class="courses-cta-button">
                            <span data-en="Contact Us Now" data-ar="تواصل معنا الآن" data-zh="立即联系我们">Contact Us Now</span>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="courses-cta-decoration unified-cta-decoration" aria-hidden="true">
                        <div class="cta-circle cta-circle-one"></div>
                        <div class="cta-circle cta-circle-two"></div>
                        <div class="unified-cta-icons">
                            <div class="unified-cta-icon"><i class="fas fa-school"></i></div>
                            <div class="unified-cta-icon"><i class="fas fa-laptop"></i></div>
                            <div class="unified-cta-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        </div>
                        <span class="cta-decoration-text">LEARN · CONNECT · GROW</span>
                    </div>

                </div>
            </div>
        </section>

    </main>

    @include('frontend.partials.Footer')

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>
</html>
