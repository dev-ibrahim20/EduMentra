<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Arabic Courses for Non-Native Speakers | EduMentra</title>

<meta name="description"
      content="Explore Arabic courses for non-native speakers at EduMentra. Learn Modern Standard Arabic, Egyptian Arabic, Business Arabic, or Quran & Tajweed online or in person in Cairo.">

<meta name="keywords"
      content="Arabic courses for non native speakers, Arabic language courses, Arabic learning programs, learn Arabic as a foreign language, Arabic classes for foreigners, Arabic language academy">

<meta name="author" content="EduMentra Learning Centre">

<meta name="robots" content="index, follow">
<meta name="googlebot" content="index, follow">

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta charset="UTF-8">

<meta name="theme-color" content="#06372F">


<!-- Canonical -->
<link rel="canonical"
      href="{{ url()->current() }}">


 <meta property="og:type" content="website">

<meta property="og:site_name" content="EduMentra">

<meta property="og:title"
      content="Arabic Courses for Non-Native Speakers | EduMentra">

<meta property="og:description"
      content="Discover Arabic learning paths at EduMentra, including Modern Standard Arabic, Egyptian Arabic, Business Arabic, and Quran & Tajweed. Learn online or in person in Cairo.">

<meta property="og:url"
      content="{{ url()->current() }}">

<meta property="og:image"
      content="{{ Vite::asset('resources/images/logo.png') }}">

<meta property="og:image:alt"
      content="Arabic language learning programmes at EduMentra">

<meta property="og:locale" content="en_US">


 <meta name="twitter:card" content="summary_large_image">

<meta name="twitter:title"
      content="Arabic Courses for Non-Native Speakers | EduMentra">

<meta name="twitter:description"
      content="Explore Arabic courses for non-native speakers. Choose your learning path and study online or in person with EduMentra.">

<meta name="twitter:image"
      content="{{ Vite::asset('resources/images/logo.png') }}">


 <link rel="icon" type="image/png" href="{{ Vite::asset('resources/images/logo.png') }}">
<link rel="apple-touch-icon" href="{{ Vite::asset('resources/images/logo.png') }}">







    @include('frontend.partials.assets')

    <link rel="preconnect" href="https://fonts.googleapis.com" />

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link
      href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Playfair+Display:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />




 <script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Arabic Courses for Non-Native Speakers",
  "description": "Explore Arabic language learning programmes at EduMentra, including Modern Standard Arabic, Egyptian Colloquial Arabic, Business Arabic, and Quran and Tajweed learning.",
  "url": "{{ url()->current() }}",
  "inLanguage": "en",
  "isPartOf": {
    "@type": "WebSite",
    "name": "EduMentra",
    "url": "{{ url('/') }}"
  },
  "about": {
    "@type": "EducationalOrganization",
    "name": "EduMentra Learning Centre",
    "email": "info@edumentra.org",
    "telephone": "+201130947464",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "16 Obour Buildings, Floor 6, Salah Salem Street",
      "addressLocality": "Cairo",
      "addressCountry": "EG"
    }
  }
}
</script>

  </head>

  <body>

   @include('frontend.partials.Navbar')

  <main>

<section class="courses-hero"
         id="coursesHero"
         aria-labelledby="coursesHeroTitle">

    <div class="courses-hero-bg" aria-hidden="true"></div>
    <div class="courses-hero-overlay" aria-hidden="true"></div>
    <div class="courses-hero-pattern" aria-hidden="true"></div>

    <div class="container">

        <div class="courses-hero-content">

             <nav class="courses-hero-breadcrumb"
                 aria-label="Breadcrumb">

                <a href="{{ route('home') }}"
                   data-en="Home"
                   data-ar="الرئيسية"
                   data-zh="首页">
                    Home
                </a>

                <i class="fas fa-chevron-right"
                   aria-hidden="true"></i>

                @if ($program)
                <a href="{{ route('frontend.program.show', ['program' => $program->id]) }}" {{ $program->translationAttributes('name') }}>{{ $program->name }}</a>

                <i class="fas fa-chevron-right"
                   aria-hidden="true"></i>

                <span aria-current="page"
                      data-en="Courses"
                      data-ar="الدورات"
                      data-zh="课程">
                    Courses
                </span>
                @else
                <span aria-current="page"
                      data-en="Arabic Courses"
                      data-ar="دورات اللغة العربية"
                      data-zh="阿拉伯语课程">
                    Arabic Courses
                </span>
                @endif

            </nav>


             @if ($program)
             <div class="courses-hero-eyebrow">

                <span aria-hidden="true"></span>

                <p {{ $program->translationAttributes('tag') }}>{{ $program->tag }}</p>

            </div>


             <h1 id="coursesHeroTitle">
                <span data-en="Courses of" data-ar="دورات" data-zh="课程：">Courses of</span>
                <span {{ $program->translationAttributes('name') }}>{{ $program->name }}</span>
            </h1>


             <p class="courses-hero-description" {{ $program->translationAttributes('description') }}>{{ $program->description }}</p>


             @else
             <div class="courses-hero-eyebrow">

                <span aria-hidden="true"></span>

                <p data-en="ARABIC COURSES FOR NON-NATIVE SPEAKERS"
                   data-ar="دورات اللغة العربية لغير الناطقين بها"
                   data-zh="面向非阿拉伯语母语者的阿拉伯语课程">
                    ARABIC COURSES FOR NON-NATIVE SPEAKERS
                </p>

            </div>


             <h1 id="coursesHeroTitle"
                data-en="Find the Right <span>Arabic Learning Path</span>"
                data-ar="اكتشف <span>مسارك المناسب لتعلم العربية</span>"
                data-zh="找到适合您的<span>阿拉伯语学习路径</span>">

                Find the Right <span>Arabic Learning Path</span>

            </h1>


             <p class="courses-hero-description"
               data-en="Explore Arabic courses for non-native speakers at EduMentra. Choose from Modern Standard Arabic, Egyptian Colloquial Arabic, Business Arabic, and Quran & Tajweed learning paths. Study online from anywhere or attend in-person classes in Nasr City, Cairo."
               data-ar="اكتشف دورات اللغة العربية لغير الناطقين بها في إديو منترا. اختر من بين اللغة العربية الفصحى، والعامية المصرية، والعربية للأعمال، ومسار القرآن الكريم والتجويد. يمكنك التعلم أونلاين من أي مكان أو حضور الدروس وجهًا لوجه في مدينة نصر، القاهرة."
               data-zh="探索 EduMentra 为非阿拉伯语母语者提供的阿拉伯语课程。您可以选择现代标准阿拉伯语、埃及口语阿拉伯语、商务阿拉伯语以及古兰经与诵读规则学习路径。您可以在线学习，也可以参加位于开罗 Nasr City 的线下课程。">

                Explore Arabic courses for non-native speakers at EduMentra.
                Choose from Modern Standard Arabic, Egyptian Colloquial Arabic,
                Business Arabic, and Quran & Tajweed learning paths.
                Study online from anywhere or attend in-person classes in
                Nasr City, Cairo.

            </p>


             @endif


             <a href="#coursesList"
               class="courses-hero-btn">

                <span data-en="Explore Arabic Courses"
                      data-ar="استكشف دورات اللغة العربية"
                      data-zh="探索阿拉伯语课程">
                    Explore Arabic Courses
                </span>

                <i class="fas fa-arrow-down"
                   aria-hidden="true"></i>

            </a>

        </div>

    </div>


     <div class="courses-hero-bottom">

        <span>EDUMENTRA</span>

        <span class="courses-hero-bottom-line"
              aria-hidden="true"></span>

        <span data-en="LEARN · CONNECT · GROW"
              data-ar="تعلّم · تواصل · تطوّر"
              data-zh="学习 · 连接 · 成长">
            LEARN · CONNECT · GROW
        </span>

    </div>

</section>
<section class="courses-list-section" id="coursesList">

    <div class="container">

        <div class="courses-section-heading">

            <div class="courses-section-eyebrow">
                <span></span>
                <p data-en="FIND YOUR LEARNING PATH"
                   data-ar="اكتشف مسارك التعليمي"
                   data-zh="找到你的学习方向">
                    FIND YOUR LEARNING PATH
                </p>
            </div>

            <h2 data-en="Explore Our <span>Learning Programs</span>"
                data-ar="استكشف <span>برامجنا التعليمية</span>"
                data-zh="探索我们的<span>学习课程</span>">
                Explore Our <span>Learning Programs</span>
            </h2>

            <p data-en="Whether you want to learn Arabic, explore culture, or develop your teaching skills, discover a program that supports your journey."
               data-ar="سواء كنت ترغب في تعلم اللغة العربية أو استكشاف الثقافة أو تطوير مهاراتك التعليمية، اكتشف البرنامج الذي يدعم رحلتك."
               data-zh="无论你想学习阿拉伯语、探索文化，还是提升教学技能，都能找到适合自己的课程。">
                Whether you want to learn Arabic, explore culture, or develop your teaching skills, discover a program that supports your journey.
            </p>

        </div>



        <div class="courses-grid">

          @if ($courses->isNotEmpty())
            @foreach ($courses as $course)
              <div class="course-card" data-category="language">
                <div class="course-card-image">
                  <img src="{{ $course->program?->pictureUrl() ?? Vite::asset('resources/images/program-1.jpg') }}"
                     alt="{{ $course->program?->name ?? 'Arabic course' }}">
                  <span class="course-card-category" {{ $course->program->translationAttributes('tag') }}>{{ $course->program->tag }}</span>
                  <div class="course-card-overlay"></div>
                </div>
                <div class="course-card-content">
                  <div class="course-card-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                  <h3 {{ $course->displayNameAttributes() }}>{{ $course->displayName() }}</h3>
                  <p {{ $course->translationAttributes('second_description', 140) }}>{{ \Illuminate\Support\Str::limit($course->second_description, 140) }}</p>
                  <span class="course-learning-mode" style="flex-wrap: wrap; gap: 6px 14px; white-space: normal; margin-left: 0;">
                    <span><i class="fas fa-user-tie" aria-hidden="true"></i> <span {{ $course->translationAttributes('course_instructor') }}>{{ $course->course_instructor }}</span></span>
                    <span><i class="far fa-clock" aria-hidden="true"></i> <span {{ \App\Models\ProgramDetail::translationDataAttributes($course->durationTranslations()) }}>{{ $course->durationTranslations()['en'] }}</span></span>
                    <span><i class="fas fa-tag" aria-hidden="true"></i> ${{ $course->priceLabel() }}</span>
                  </span>
                  <a href="{{ route('frontend.course.show', ['course' => $course->id]) }}" class="course-card-link">
                    <span data-en="Details & Apply" data-ar="التفاصيل والتقديم" data-zh="详情与报名">التفاصيل والتقديم</span>
                    <i class="fas fa-arrow-right"></i>
                  </a>
                </div>
              </div>
            @endforeach
          @endif
          @if ($courses->isEmpty())
            @include('frontend.partials.empty-state', [
                'icon' => 'fas fa-book-open',
                'title' => ['en' => 'No courses are available at the moment.', 'ar' => 'لا يوجد كورسات حاليًا.', 'zh' => '目前暂无课程。'],
                'text' => $program ? ['en' => 'New courses for this program are being prepared. Contact our team and we will let you know as soon as they open.', 'ar' => 'نعمل حاليًا على تجهيز كورسات جديدة لهذا البرنامج. تواصل مع فريقنا وسنبلغك فور فتحها.', 'zh' => '我们正在为该项目准备新课程。请联系我们的团队，课程开放时我们会第一时间通知您。'] : ['en' => 'We are preparing new learning paths for you. Contact our team and we will let you know as soon as new courses open.', 'ar' => 'نعمل حاليًا على تجهيز مسارات تعليمية جديدة لك. تواصل مع فريقنا وسنبلغك فور فتح الكورسات الجديدة.', 'zh' => '我们正在为您准备新的学习路径。请联系我们的团队，新课程开放时我们会第一时间通知您。'],
                'actions' => [
                    ['url' => route('frontend.contact'), 'icon' => 'fas fa-paper-plane', 'label' => ['en' => 'Contact Us', 'ar' => 'تواصل معنا', 'zh' => '联系我们']],
                    $program
                        ? ['url' => route('frontend.program.show', ['program' => $program->id]), 'icon' => 'fas fa-arrow-left', 'label' => ['en' => 'Back to Program', 'ar' => 'العودة للبرنامج', 'zh' => '返回项目'], 'variant' => 'secondary']
                        : ['url' => route('home'), 'icon' => 'fas fa-home', 'label' => ['en' => 'Back to Home', 'ar' => 'العودة للرئيسية', 'zh' => '返回首页'], 'variant' => 'secondary'],
                ],
            ])
          @endif
        </div>

        <div class="courses-section-bottom">

            <p data-en="Not sure which program is right for you?"
               data-ar="لست متأكدًا من البرنامج المناسب لك؟"
               data-zh="不确定哪个课程适合你？">
                Not sure which program is right for you?
            </p>

            <a href="{{ route('frontend.contact') }}">
                <span data-en="Talk to Our Team"
                      data-ar="تواصل مع فريقنا"
                      data-zh="联系我们的团队">
                    Talk to Our Team
                </span>
                <i class="fas fa-arrow-right"></i>
            </a>

        </div>

    </div>

</section>







  </main>

 @include('frontend.partials.Footer')




    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  </body>
</html>
