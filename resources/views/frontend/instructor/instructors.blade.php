<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Arabic Language Teachers & Instructors | EduMentra</title>

    <meta
      name="description"
      content="Meet the Arabic language instructors at EduMentra in Cairo. Discover their teaching expertise and learner-focused approach to Arabic education for non-native speakers."
    />

    <meta
      name="keywords"
      content="Arabic language instructors, Arabic teachers in Cairo, Arabic tutors for foreigners, Arabic language educators, Arabic teachers for non-native speakers, EduMentra"
    />

    <link rel="canonical" href="{{ url()->current() }}" />

    <meta property="og:type" content="website" />
    <meta
      property="og:title"
      content="Meet Our Arabic Language Instructors | EduMentra"
    />
    <meta
      property="og:description"
      content="Discover the educators behind EduMentra's Arabic language programmes and their approach to helping non-native speakers learn Arabic."
    />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta
      property="og:image"
      content="{{ Vite::asset('resources/images/logo.png') }}"
    />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Arabic Language Teachers | EduMentra" />
    <meta
      name="twitter:description"
      content="Meet the educators helping learners develop their Arabic language skills with EduMentra."
    />
    <meta
      name="twitter:image"
      content="{{ Vite::asset('resources/images/logo.png') }}"
    />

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

  </head>

  <body>
    @include('frontend.partials.Navbar')

    <main>
      <section
        class="courses-hero"
        id="coursesHero"
        aria-labelledby="coursesHeroTitle"
      >
        <div class="instructors-hero-bg" aria-hidden="true"></div>
        <div class="courses-hero-overlay" aria-hidden="true"></div>
        <div class="courses-hero-pattern" aria-hidden="true"></div>

        <div class="container">
          <div class="courses-hero-content">
            <nav class="courses-hero-breadcrumb" aria-label="Breadcrumb">
              <a
                href="{{ route('home') }}"
                data-en="Home"
                data-ar="الرئيسية"
                data-zh="首页"
              >
                Home
              </a>

              <i class="fas fa-chevron-right" aria-hidden="true"></i>

              <span
                aria-current="page"
                data-en="Our Instructors"
                data-ar="معلمونا"
                data-zh="我们的教师"
              >
                Our Instructors
              </span>
            </nav>

            <div class="courses-hero-eyebrow">
              <span></span>
              <p
                data-en="MEET OUR ARABIC EDUCATORS"
                data-ar="تعرّف على معلمي اللغة العربية"
                data-zh="认识我们的阿拉伯语教师"
              >
                MEET OUR ARABIC EDUCATORS
              </p>
            </div>

            <h1
              id="coursesHeroTitle"
              data-en="Learn Arabic with <span>Inspiring Educators</span>"
              data-ar="تعلّم اللغة العربية مع <span>معلمين ملهمين</span>"
              data-zh="与<span>优秀的教育者一起学习阿拉伯语</span>"
            >
              Learn Arabic with <span>Inspiring Educators</span>
            </h1>

            <p
              class="courses-hero-description"
              data-en="Discover the educators behind EduMentra's Arabic language programmes. Explore their teaching expertise, educational backgrounds, and learner-focused approach to helping non-native speakers develop their Arabic skills with confidence."
              data-ar="تعرّف على المعلمين القائمين على برامج اللغة العربية في إديو منترا. اكتشف خبراتهم التعليمية وخلفياتهم الأكاديمية وأساليبهم التي تركز على المتعلم، لمساعدة الناطقين بغير العربية على تطوير مهاراتهم اللغوية بثقة."
              data-zh="了解 EduMentra 阿拉伯语课程背后的教育者，探索他们的教学专长、教育背景以及以学习者为中心的教学方式，帮助非阿拉伯语母语者自信地提升阿拉伯语能力。"
            >
              Discover the educators behind EduMentra's Arabic language
              programmes. Explore their teaching expertise, educational
              backgrounds, and learner-focused approach to helping non-native
              speakers develop their Arabic skills with confidence.
            </p>

            <a href="#instructors" class="courses-hero-btn">
              <span
                data-en="Meet Our Instructors"
                data-ar="تعرّف على معلمينا"
                data-zh="认识我们的教师"
              >
                Meet Our Instructors
              </span>
              <i class="fas fa-arrow-down" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        <div class="courses-hero-bottom">
          <span>EDUMENTRA</span>
          <span class="courses-hero-bottom-line"></span>
          <span
            data-en="EXPERTISE · GUIDANCE · GROWTH"
            data-ar="الخبرة · التوجيه · التطور"
            data-zh="专业 · 指导 · 成长"
          >
            EXPERTISE · GUIDANCE · GROWTH
          </span>
        </div>
      </section>

      <section
        class="instructors-section"
        id="instructors"
        aria-labelledby="instructorsTitle"
      >
        <div class="container">
          <div class="instructors-header">
            <div class="instructors-section-label">
              <span></span>
              <p
                data-en="Meet Our Instructors"
                data-ar="تعرّف على معلمينا"
                data-zh="认识我们的教师"
              >
                Meet Our Instructors
              </p>
            </div>

            <h2
              id="instructorsTitle"
              data-en="Meet the Instructors Who <span>Guide Your Journey</span>"
              data-ar="تعرّف على المعلمين الذين <span>يرافقون رحلتك التعليمية</span>"
              data-zh="认识那些<span>引领你学习之旅的教育者</span>"
            >
              Meet the Instructors Who <span>Guide Your Journey</span>
            </h2>

            <p
              data-en="At EduMentra, our Instructors support learners at different stages of their Arabic language journey. Explore their areas of expertise and discover the teaching approaches that help non-native speakers develop their language skills."
              data-ar="في إديو منترا، يدعم معلمونا المتعلمين في مختلف مراحل رحلتهم مع اللغة العربية. تعرّف على مجالات تخصصهم وأساليبهم التعليمية التي تساعد الناطقين بغير العربية على تطوير مهاراتهم اللغوية."
              data-zh="在 EduMentra，教师们为处于不同阿拉伯语学习阶段的学习者提供支持。了解他们的专业领域和教学方法，帮助非阿拉伯语母语者逐步提升语言能力。"
            >
              At EduMentra, our Instructors support learners at different stages
              of their Arabic language journey. Explore their areas of expertise
              and discover the teaching approaches that help non-native speakers
              develop their language skills.
            </p>
          </div>

          <div class="instructors-grid">
            @if ($instructors->isNotEmpty())
              @foreach ($instructors as $instructor)
                <article class="instructor-card">
                  <div class="instructor-card-image">
                    <img src="{{ asset('storage/'.$instructor->picture) }}"
                       alt="{{ $instructor->name }}"
                       loading="lazy"
                       decoding="async">
                    <span class="instructor-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="instructor-image-overlay" aria-hidden="true"></div>
                  </div>
                  <div class="instructor-card-content">
                    <span class="instructor-card-role" {{ $instructor->translationAttributes('specialization') }}>{{ $instructor->specialization }}</span>
                    <h3 {{ $instructor->translationAttributes('name') }}>{{ $instructor->name }}</h3>
                    <p {{ $instructor->translationAttributes('description') }}>{{ $instructor->description }}</p>
                    <a href="{{ route('frontend.instructor.show', ['instructor' => $instructor->slug]) }}" class="instructor-discover-btn">
                      <span data-en="Discover More"
                            data-ar="اكتشف المزيد"
                            data-zh="了解更多">Discover More</span>
                      <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                  </div>
                </article>
              @endforeach
            @endif
            @if ($instructors->isEmpty())
             @include('frontend.partials.empty-state', [
                 'icon' => 'fas fa-chalkboard-teacher',
                 'title' => ['en' => 'No instructors are available at the moment.', 'ar' => 'لا يوجد معلمين حاليا.', 'zh' => '目前暂无教师。'],
                 'text' => ['en' => 'We are preparing the profiles of our teaching team. Contact us and we will help you find the right instructor for your level and goals.', 'ar' => 'نعمل حاليًا على تجهيز صفحات فريق المعلمين. تواصل معنا وسنساعدك في اختيار المعلم المناسب لمستواك وأهدافك.', 'zh' => '我们正在准备教师团队的介绍。请联系我们，我们会根据您的水平和目标帮您找到合适的教师。'],
                 'actions' => [
                     ['url' => route('frontend.contact'), 'icon' => 'fas fa-paper-plane', 'label' => ['en' => 'Contact Us', 'ar' => 'تواصل معنا', 'zh' => '联系我们']],
                     ['url' => route('frontend.courses'), 'icon' => 'fas fa-book-open', 'label' => ['en' => 'Browse Courses', 'ar' => 'تصفح الكورسات', 'zh' => '浏览课程'], 'variant' => 'secondary'],
                 ],
             ])
             @php
               /* The static placeholder cards below are intentionally not rendered. */
             @endphp
             @if (false)
             <article class="instructor-card">
              <div class="instructor-card-image">
                <img
                  src="{{ Vite::asset('resources/images/instructor.jpg') }}"
                  alt="Arabic language instructor at EduMentra"
                  loading="lazy"
                  decoding="async"
                />

                <span class="instructor-number">01</span>

                <div class="instructor-image-overlay" aria-hidden="true"></div>
              </div>

              <div class="instructor-card-content">
                <span
                  class="instructor-card-role"
                  data-en="ARABIC LANGUAGE EDUCATOR"
                  data-ar="معلم اللغة العربية"
                  data-zh="阿拉伯语教师"
                >
                  ARABIC LANGUAGE EDUCATOR
                </span>

                <h3
                  data-en="Instructor Name"
                  data-ar="اسم المعلم"
                  data-zh="教师姓名"
                >
                  Instructor Name
                </h3>

                <p
                  data-en="Supports Arabic language learners in developing practical communication skills, improving their understanding, and building confidence through engaging learning experiences."
                  data-ar="يساعد متعلمي اللغة العربية على تطوير مهارات التواصل العملي وتحسين فهمهم للغة وبناء الثقة من خلال تجارب تعليمية تفاعلية."
                  data-zh="通过生动的学习体验，帮助阿拉伯语学习者提升实际交流能力、加深语言理解并建立学习信心。"
                >
                  Supports Arabic language learners in developing practical
                  communication skills, improving their understanding, and
                  building confidence through engaging learning experiences.
                </p>

                <a
                  href="{{ route('frontend.instructors') }}"
                  class="instructor-discover-btn"
                  aria-label="Discover more about this Arabic language instructor"
                >
                  <span
                    data-en="Discover More"
                    data-ar="اكتشف المزيد"
                    data-zh="了解更多"
                  >
                    Discover More
                  </span>
                  <i class="fas fa-arrow-left" aria-hidden="true"></i>
                  <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
              </div>
            </article>

            <article class="instructor-card">
              <div class="instructor-card-image">
                <img
                  src="{{ Vite::asset('resources/images/instructor.jpg') }}"
                  alt="Quran and Islamic studies educator at EduMentra"
                  loading="lazy"
                  decoding="async"
                />

                <span class="instructor-number">02</span>

                <div class="instructor-image-overlay" aria-hidden="true"></div>
              </div>

              <div class="instructor-card-content">
                <span
                  class="instructor-card-role"
                  data-en="QURAN & ISLAMIC STUDIES"
                  data-ar="القرآن الكريم والدراسات الإسلامية"
                  data-zh="古兰经与伊斯兰研究"
                >
                  QURAN & ISLAMIC STUDIES
                </span>

                <h3
                  data-en="Instructor Name"
                  data-ar="اسم المعلم"
                  data-zh="教师姓名"
                >
                  Instructor Name
                </h3>

                <p
                  data-en="Guides learners through Quran-focused learning, supporting the development of recitation skills and a deeper understanding of Quranic Arabic in a supportive environment."
                  data-ar="يرشد المتعلمين في دراسة القرآن الكريم، ويدعم تطوير مهارات التلاوة وفهم اللغة العربية القرآنية ضمن بيئة تعليمية داعمة."
                  data-zh="在支持性的学习环境中，引导学习者学习古兰经，培养诵读技能并加深对古兰经阿拉伯语的理解。"
                >
                  Guides learners through Quran-focused learning, supporting the
                  development of recitation skills and a deeper understanding of
                  Quranic Arabic in a supportive environment.
                </p>

                <a
                  href="{{ route('frontend.instructors') }}"
                  class="instructor-discover-btn"
                  aria-label="Discover more about this Quran and Islamic studies educator"
                >
                  <span
                    data-en="Discover More"
                    data-ar="اكتشف المزيد"
                    data-zh="了解更多"
                  >
                    Discover More
                  </span>
                  <i class="fas fa-arrow-left" aria-hidden="true"></i>
                  <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
              </div>
            </article>

            <article class="instructor-card">
              <div class="instructor-card-image">
                <img
                  src="{{ Vite::asset('resources/images/instructor.jpg') }}"
                  alt="Education and teacher development trainer at EduMentra"
                  loading="lazy"
                  decoding="async"
                />

                <span class="instructor-number">03</span>

                <div class="instructor-image-overlay" aria-hidden="true"></div>
              </div>

              <div class="instructor-card-content">
                <span
                  class="instructor-card-role"
                  data-en="EDUCATOR & TRAINER"
                  data-ar="معلم ومدرب تربوي"
                  data-zh="教育工作者与培训师"
                >
                  EDUCATOR & TRAINER
                </span>

                <h3
                  data-en="Instructor Name"
                  data-ar="اسم المعلم"
                  data-zh="教师姓名"
                >
                  Instructor Name
                </h3>

                <p
                  data-en="Contributes to teacher development through educational guidance, teaching practice, and approaches designed to support effective and engaging learning experiences."
                  data-ar="يساهم في تطوير المعلمين من خلال التوجيه التربوي والممارسات التعليمية والأساليب التي تدعم تجارب تعلم فعالة وتفاعلية."
                  data-zh="通过教育指导、教学实践和相关方法，参与教师发展，支持打造有效且富有吸引力的学习体验。"
                >
                  Contributes to teacher development through educational
                  guidance, teaching practice, and approaches designed to
                  support effective and engaging learning experiences.
                </p>

                <a
                  href="{{ route('frontend.instructors') }}"
                  class="instructor-discover-btn"
                  aria-label="Discover more about this educator and trainer"
                >
                  <span
                    data-en="Discover More"
                    data-ar="اكتشف المزيد"
                    data-zh="了解更多"
                  >
                    Discover More
                  </span>
                  <i class="fas fa-arrow-left" aria-hidden="true"></i>
                  <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
              </div>
            </article>
            @endif
            @endif
          </div>
        </div>
      </section>
    </main>


 @include('frontend.partials.Footer')
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  </body>
</html>
