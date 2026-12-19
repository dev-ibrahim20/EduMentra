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
      href="https://YOUR-DOMAIN.com/courses.html">


 <meta property="og:type" content="website">

<meta property="og:site_name" content="EduMentra">

<meta property="og:title"
      content="Arabic Courses for Non-Native Speakers | EduMentra">

<meta property="og:description"
      content="Discover Arabic learning paths at EduMentra, including Modern Standard Arabic, Egyptian Arabic, Business Arabic, and Quran & Tajweed. Learn online or in person in Cairo.">

<meta property="og:url"
      content="https://YOUR-DOMAIN.com/courses.html">

<meta property="og:image"
      content="https://YOUR-DOMAIN.com/images/courses-og.jpg">

<meta property="og:image:alt"
      content="Arabic language learning programmes at EduMentra">

<meta property="og:locale" content="en_US">


 <meta name="twitter:card" content="summary_large_image">

<meta name="twitter:title"
      content="Arabic Courses for Non-Native Speakers | EduMentra">

<meta name="twitter:description"
      content="Explore Arabic courses for non-native speakers. Choose your learning path and study online or in person with EduMentra.">

<meta name="twitter:image"
      content="https://YOUR-DOMAIN.com/images/courses-og.jpg">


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
  "url": "https://YOUR-DOMAIN.com/courses.html",
  "inLanguage": "en",
  "isPartOf": {
    "@type": "WebSite",
    "name": "EduMentra",
    "url": "https://YOUR-DOMAIN.com/"
  },
  "about": {
    "@type": "EducationalOrganization",
    "name": "EduMentra Learning Centre",
    "email": "info@edumentra.com",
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
                  <img src="{{ $course->program?->picture ? asset('storage/'.$course->program->picture) : Vite::asset('resources/images/program-1.jpg') }}"
                     alt="{{ $course->program?->name ?? 'Arabic course' }}">
                  <span class="course-card-category" {{ $course->program->translationAttributes('tag') }}>{{ $course->program->tag }}</span>
                  <div class="course-card-overlay"></div>
                </div>
                <div class="course-card-content">
                  <div class="course-card-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                  <h3 {{ $course->program->translationAttributes('name') }}>{{ $course->program->name }}</h3>
                  <p {{ $course->translationAttributes('second_description', 140) }}>{{ \Illuminate\Support\Str::limit($course->second_description, 140) }}</p>
                  <span class="course-learning-mode" style="flex-wrap: wrap; gap: 6px 14px; white-space: normal; margin-left: 0;">
                    <span><i class="fas fa-user-tie" aria-hidden="true"></i> <span {{ $course->translationAttributes('course_instructor') }}>{{ $course->course_instructor }}</span></span>
                    <span><i class="far fa-clock" aria-hidden="true"></i> {{ $course->durationLabel() }}</span>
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
          @if ($courses->isEmpty() && $program)
            <p style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem;"
               data-en="No courses are available in this program yet."
               data-ar="لا توجد دورات متاحة في هذا البرنامج حاليًا."
               data-zh="该项目暂时没有可用课程。">
                No courses are available in this program yet.
            </p>
          @endif
          @if ($courses->isEmpty() && ! $program)
            <div class="course-card" data-category="language">

                <div class="course-card-image">
                    <img src="{{ Vite::asset('resources/images/program-1.jpg') }}"
                         alt="Modern Standard Arabic learning">

                    <span class="course-card-category"
                          data-en="ARABIC LANGUAGE"
                          data-ar="اللغة العربية"
                          data-zh="阿拉伯语">
                        ARABIC LANGUAGE
                    </span>

                    <div class="course-card-overlay"></div>
                </div>

                <div class="course-card-content">

                    <div class="course-card-number">01</div>

                    <h3 data-en="Modern Standard Arabic"
                        data-ar="اللغة العربية الفصحى"
                        data-zh="现代标准阿拉伯语">
                        Modern Standard Arabic
                    </h3>

                    <p data-en="Build your Arabic language foundation and develop your skills in reading, writing, listening, and speaking."
                       data-ar="أسّس مهاراتك في اللغة العربية وطوّر قدراتك في القراءة والكتابة والاستماع والتحدث."
                       data-zh="建立阿拉伯语基础，提升阅读、写作、听力和口语能力。">
                        Build your Arabic language foundation and develop your skills in reading, writing, listening, and speaking.
                    </p>

    <span class="course-learning-mode">
        <input type="radio" disabled checked>
        <span data-en="On-site"
              data-ar="حضوري"
              data-zh="线下学习">
            On-site
        </span>
    </span>
                    <a href="course-details.html" class="course-card-link">
                        <span data-en="Discover Program"
                              data-ar="اكتشف البرنامج"
                              data-zh="了解课程">
                            Discover Program
                        </span>

                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>


            <div class="course-card" data-category="language">

                <div class="course-card-image">
                    <img src="{{ Vite::asset('resources/images/program-1.jpg') }}"
                         alt="Egyptian Arabic language learning">

                    <span class="course-card-category"
                          data-en="ARABIC LANGUAGE"
                          data-ar="اللغة العربية"
                          data-zh="阿拉伯语">
                        ARABIC LANGUAGE
                    </span>

                    <div class="course-card-overlay"></div>
                </div>

                <div class="course-card-content">

                    <div class="course-card-number">02</div>

                    <h3 data-en="Egyptian Colloquial Arabic"
                        data-ar="العامية المصرية"
                        data-zh="埃及阿拉伯语">
                        Egyptian Colloquial Arabic
                    </h3>

                    <p data-en="Learn everyday Egyptian expressions and improve your ability to communicate naturally in real-life situations."
                       data-ar="تعلّم التعبيرات المصرية اليومية وطوّر قدرتك على التواصل بطلاقة في المواقف الحياتية."
                       data-zh="学习日常埃及语表达，提高在真实生活场景中的自然交流能力。">
                        Learn everyday Egyptian expressions and improve your ability to communicate naturally in real-life situations.
                    </p>

    <span class="course-learning-mode">
        <input type="radio" disabled checked>
        <span data-en="On-site"
              data-ar="حضوري"
              data-zh="线下学习">
            On-site
        </span>
    </span>
                    <a href="course-details.html" class="course-card-link">
                        <span data-en="Discover Program"
                              data-ar="اكتشف البرنامج"
                              data-zh="了解课程">
                            Discover Program
                        </span>
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>


            <div class="course-card" data-category="culture">

                <div class="course-card-image">
                    <img src="{{ Vite::asset('resources/images/program-1.jpg') }}"
                         alt="Quran and Islamic learning">

                    <span class="course-card-category"
                          data-en="ISLAMIC LEARNING"
                          data-ar="التعلم الإسلامي"
                          data-zh="伊斯兰学习">
                        ISLAMIC LEARNING
                    </span>

                    <div class="course-card-overlay"></div>
                </div>

                <div class="course-card-content">

                    <div class="course-card-number">03</div>

                    <h3 data-en="Quran & Islamic Learning"
                        data-ar="القرآن الكريم والتعلم الإسلامي"
                        data-zh="古兰经与伊斯兰学习">
                        Quran & Islamic Learning
                    </h3>

                    <p data-en="Explore Quranic and Islamic learning through an educational experience shaped around your learning needs."
                       data-ar="استكشف تعلم القرآن الكريم والمعارف الإسلامية من خلال تجربة تعليمية تراعي احتياجاتك."
                       data-zh="通过符合个人学习需求的教育体验，探索古兰经与伊斯兰知识。">
                        Explore Quranic and Islamic learning through an educational experience shaped around your learning needs.
                    </p>

    <span class="course-learning-mode">
        <input type="radio" disabled checked>
        <span data-en="On-site"
              data-ar="حضوري"
              data-zh="线下学习">
            On-site
        </span>
    </span>
                    <a href="course-details.html" class="course-card-link">
                        <span data-en="Discover Program"
                              data-ar="اكتشف البرنامج"
                              data-zh="了解课程">
                            Discover Program
                        </span>
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>


            <div class="course-card" data-category="culture">

                <div class="course-card-image">
                    <img src="{{ Vite::asset('resources/images/program-1.jpg') }}"
                         alt="Arabic and Islamic culture">

                    <span class="course-card-category"
                          data-en="CULTURAL LEARNING"
                          data-ar="التعلم الثقافي"
                          data-zh="文化学习">
                        CULTURAL LEARNING
                    </span>

                    <div class="course-card-overlay"></div>
                </div>

                <div class="course-card-content">

                    <div class="course-card-number">04</div>

                    <h3 data-en="Arabic & Islamic Culture"
                        data-ar="الثقافة العربية والإسلامية"
                        data-zh="阿拉伯与伊斯兰文化">
                        Arabic & Islamic Culture
                    </h3>

                    <p data-en="Discover the traditions, values, heritage, and cultural perspectives that shape Arabic and Islamic societies."
                       data-ar="تعرّف على التقاليد والقيم والتراث والمنظورات الثقافية التي تشكل المجتمعات العربية والإسلامية."
                       data-zh="了解塑造阿拉伯与伊斯兰社会的传统、价值观、遗产与文化视角。">
                        Discover the traditions, values, heritage, and cultural perspectives that shape Arabic and Islamic societies.
                    </p>

    <span class="course-learning-mode">
        <input type="radio" disabled checked>
        <span data-en="On-site"
              data-ar="حضوري"
              data-zh="线下学习">
            On-site
        </span>
    </span>
                    <a href="course-details.html" class="course-card-link">
                        <span data-en="Discover Program"
                              data-ar="اكتشف البرنامج"
                              data-zh="了解课程">
                            Discover Program
                        </span>
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>


            <div class="course-card" data-category="teachers">

                <div class="course-card-image">
                    <img src="{{ Vite::asset('resources/images/program-1.jpg') }}"
                         alt="Educator development">

                    <span class="course-card-category"
                          data-en="PROFESSIONAL DEVELOPMENT"
                          data-ar="التطوير المهني"
                          data-zh="专业发展">
                        PROFESSIONAL DEVELOPMENT
                    </span>

                    <div class="course-card-overlay"></div>
                </div>

                <div class="course-card-content">

                    <div class="course-card-number">05</div>

                    <h3 data-en="Educator Development"
                        data-ar="تطوير المعلمين"
                        data-zh="教育工作者发展">
                        Educator Development
                    </h3>

                    <p data-en="Explore opportunities to strengthen your teaching practice and expand your professional educational skills."
                       data-ar="استكشف فرصًا لتعزيز ممارساتك التعليمية وتوسيع مهاراتك المهنية في مجال التعليم."
                       data-zh="探索提升教学实践、拓展专业教育技能的机会。">
                        Explore opportunities to strengthen your teaching practice and expand your professional educational skills.
                    </p>
 <span class="course-learning-mode">
        <input type="radio" disabled checked>
        <span data-en="On-site"
              data-ar="حضوري"
              data-zh="线下学习">
            On-site
        </span>
    </span>
                    <a href="course-details.html" class="course-card-link">
                        <span data-en="Discover Program"
                              data-ar="اكتشف البرنامج"
                              data-zh="了解课程">
                            Discover Program
                        </span>
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

            </div>

          @endif
        </div>

        <div class="courses-section-bottom">

            <p data-en="Not sure which program is right for you?"
               data-ar="لست متأكدًا من البرنامج المناسب لك؟"
               data-zh="不确定哪个课程适合你？">
                Not sure which program is right for you?
            </p>

            <a href="contact.html">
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
