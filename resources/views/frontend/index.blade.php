<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>EduMentra | Arabic Language Learning Centre in Cairo</title>

<meta name="description"
      content="Discover Arabic language learning at EduMentra. Explore online and on-site Arabic learning options for non-native speakers, and connect with Arabic language and culture.">

<meta name="robots" content="index, follow">

<link rel="canonical" href="https://YOUR-DOMAIN.com/">

<meta property="og:type" content="website">
<meta property="og:title" content="EduMentra | Arabic Language Learning Centre in Cairo">
<meta property="og:description" content="Explore Arabic language learning opportunities online and on-site with EduMentra in Cairo.">
<meta property="og:url" content="https://YOUR-DOMAIN.com/">
<meta property="og:image" content="https://YOUR-DOMAIN.com/resources/images/edumentra-video-cover.jpg">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="EduMentra | Arabic Language Learning Centre in Cairo">
<meta name="twitter:description" content="Learn Arabic, build communication skills, and connect with Arabic culture.">
<meta name="twitter:image" content="https://YOUR-DOMAIN.com/resources/images/edumentra-video-cover.jpg">


    @include('frontend.partials.assets')

  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=IBM+Plex+Sans+Arabic:wght@100;200;300;400;500;600;700&family=Noto+Sans+SC:wght@100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />




<script type="application/ld+json">
{
    "@@context": "https://schema.org",
  "@type": "EducationalOrganization",
  "@id": "https://edumentra.com/#organization",
  "name": "EduMentra Learning Centre",
  "url": "https://edumentra.com/",
  "logo": "https://edumentra.com/resources/images/logo.png",
  "image": "https://edumentra.com/resources/images/edumentra-video-cover.jpg",
  "description": "EduMentra is an education and Training centre based in Cairo, Egypt, specialising in Arabic language education for non-native speakers.",
  "telephone": "+201130947464",
  "email": "info@edumentra.com",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "16 Obour Buildings, Floor 6, Salah Salem Street",
    "addressLocality": "Cairo",
    "addressCountry": "EG"
  },
  "areaServed": [
    {
      "@type": "City",
      "name": "Cairo"
    },
    {
      "@type": "Country",
      "name": "Egypt"
    },
    {
      "@type": "Place",
      "name": "Worldwide"
    }
  ],
  "knowsAbout": [
    "Modern Standard Arabic",
    "Egyptian Colloquial Arabic",
    "Arabic for Non-Native Speakers",
    "Quran Recitation",
    "Tajweed",
    "Business Arabic"
  ]
}
</script>
  </head>

  <body>


@include('frontend.partials.Navbar')



    <main>




<section class="hero-section" id="home">

    <div class="hero-slider">

         <div class="hero-slide active"
            style="background-image: url('{{ Vite::asset('resources/images/hero-1.png') }}');">

            <div class="hero-overlay"></div>

            <div class="container-fluid hero-container">

                <div class="hero-content">

                    <div class="hero-eyebrow">
                        <span></span>

                        <p data-en="Arabic Learning for a World Without Borders."
                            data-ar="تعلم اللغة العربية لعالم بلا حدود."
                            data-zh="面向全球学习者的阿拉伯语教育。">
                            Arabic Learning for a World Without Borders.
                        </p>
                    </div>

                    <h1 data-en="Learn Arabic with Confidence."
                        data-ar="تعلم اللغة العربية بثقة."
                        data-zh="自信地学习阿拉伯语。">

                        Learn Arabic with
                        <span>Confidence.</span>

                    </h1>

                    <p class="hero-description"
                        data-en="Discover Arabic courses designed for non-native speakers. Build your language skills through practical lessons, personalised learning, and meaningful cultural experiences."
                        data-ar="اكتشف برامج تعليم اللغة العربية المصممة لغير الناطقين بها. طور مهاراتك اللغوية من خلال دروس عملية وتجربة تعليمية مخصصة وأنشطة ثقافية هادفة."
                        data-zh="探索专为非阿拉伯语母语者设计的阿拉伯语课程，通过实用课程、个性化学习和丰富的文化体验提升语言能力。">

                        Discover Arabic courses designed for non-native
                        speakers. Build your language skills through practical
                        lessons, personalised learning, and meaningful
                        cultural experiences.

                    </p>

                    <div class="hero-buttons">

                        <a href="#programs" class="primary-btn">

                            <span data-en="Explore Our Courses"
                                data-ar="اكتشف كورساتنا"
                                data-zh="探索我们的课程">
                                Explore Our Courses
                            </span>

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                        <button class="video-btn open-video-modal">

                            <span class="play-icon">
                                <i class="fas fa-play"></i>
                            </span>

                            <span data-en="Watch Video"
                                data-ar="شاهد الفيديو"
                                data-zh="观看视频">
                                Watch Video
                            </span>

                        </button>

                    </div>

                </div>

            </div>

        </div>


         <div class="hero-slide"
            style="background-image: url('{{ Vite::asset('resources/images/hero2.png') }}');">

            <div class="hero-overlay"></div>

            <div class="container-fluid hero-container">

                <div class="hero-content">

                    <div class="hero-eyebrow">
                        <span></span>

                        <p data-en="Learn the Language. Experience the Culture."
                            data-ar="تعلم اللغة واكتشف الثقافة."
                            data-zh="学习语言，体验文化。">
                            Learn the Language. Experience the Culture.
                        </p>
                    </div>

                    <h2 data-en="More Than Language. A Cultural Journey."
                        data-ar="أكثر من مجرد لغة، إنها رحلة ثقافية."
                        data-zh="不止是一门语言，更是一场文化之旅。">

                        More Than Language.
                        <span>A Cultural</span> Journey.

                    </h2>

                    <p class="hero-description"
                        data-en="Explore Egyptian Arabic and everyday conversations while discovering the traditions, people, and culture behind the language."
                        data-ar="اكتشف اللهجة المصرية ومهارات المحادثة اليومية، وتعرف على العادات والتقاليد والثقافة المرتبطة باللغة العربية."
                        data-zh="学习埃及阿拉伯语和日常交流，同时探索语言背后的传统、人文与文化。">

                        Explore Egyptian Arabic and everyday conversations
                        while discovering the traditions, people, and culture
                        behind the language.

                    </p>

                    <div class="hero-buttons">

                        <a href="#programs" class="primary-btn">

                            <span data-en="Discover Learning Paths"
                                data-ar="اكتشف مسارات التعلم"
                                data-zh="探索学习路径">
                                Discover Learning Paths
                            </span>

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                        <button class="video-btn open-video-modal">

                            <span class="play-icon">
                                <i class="fas fa-play"></i>
                            </span>

                            <span data-en="Watch Video"
                                data-ar="شاهد الفيديو"
                                data-zh="观看视频">
                                Watch Video
                            </span>

                        </button>

                    </div>

                </div>

            </div>

        </div>


         <div class="hero-slide"
            style="background-image: url('{{ Vite::asset('resources/images/hero-3.png') }}');">

            <div class="hero-overlay"></div>

            <div class="container-fluid hero-container">

                <div class="hero-content">

                    <div class="hero-eyebrow">
                        <span></span>

                        <p data-en="Flexible Learning. Personalised Progress."
                            data-ar="تعلم مرن وتقدم يناسب أهدافك."
                            data-zh="灵活学习，个性化成长。">
                            Flexible Learning. Personalised Progress.
                        </p>
                    </div>

                    <h2 data-en="Your Arabic Learning Journey Starts Here."
                        data-ar="رحلتك في تعلم العربية تبدأ من هنا."
                        data-zh="您的阿拉伯语学习之旅从这里开始。">

                        Your Arabic Learning
                        <span>Journey</span> Starts Here.

                    </h2>

                    <p class="hero-description"
                        data-en="Join our online Arabic classes from anywhere or learn with us in Cairo. Choose a learning experience that fits your goals, level, and lifestyle."
                        data-ar="انضم إلى دروسنا لتعلم العربية عبر الإنترنت من أي مكان، أو تعلم معنا في القاهرة. اختر التجربة التعليمية التي تناسب أهدافك ومستواك وأسلوب حياتك."
                        data-zh="无论身在何处，都可以参加我们的在线阿拉伯语课程，也可以在开罗与我们一起学习。选择符合您目标、水平和生活方式的学习体验。">

                        Join our online Arabic classes from anywhere or learn
                        with us in Cairo. Choose a learning experience that
                        fits your goals, level, and lifestyle.

                    </p>

                    <div class="hero-buttons">

                        <a href="#programs" class="primary-btn">

                            <span data-en="Start Learning"
                                data-ar="ابدأ التعلم"
                                data-zh="开始学习">
                                Start Learning
                            </span>

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                        <button class="video-btn open-video-modal">

                            <span class="play-icon">
                                <i class="fas fa-play"></i>
                            </span>

                            <span data-en="Watch Video"
                                data-ar="شاهد الفيديو"
                                data-zh="观看视频">
                                Watch Video
                            </span>

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>


   <div class="hero-slider-controls">

        <button class="slider-arrow prev-slide"
            aria-label="Previous slide">
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        <div class="slider-dots"></div>

        <span class="slide-counter">
            <span class="current-slide">01</span>
            /
            <span>03</span>
        </span>

        <button class="slider-arrow next-slide"
            aria-label="Next slide">
            <i class="fa-solid fa-chevron-right"></i>
        </button>

    </div>

</section>





<section class="about-section" id="about">

    <div class="container">

        <div class="row align-items-center g-4">

             <div class="col-lg-6">

                <div class="about-visual">

                    <div class="about-main-image">

                        <img src="{{ Vite::asset('resources/images/about-2.jpg') }}"
                             alt="EduMentra Arabic language learning and education">

                        <div class="about-image-overlay"></div>

                    </div>

                    <div class="about-image-label">

                        <div class="label-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>

                        <div>

                            <h4 data-en="Arabic Language Education"
                                data-ar="تعليم اللغة العربية"
                                data-zh="阿拉伯语教育">
                                Arabic Language Education
                            </h4>

                            <p data-en="Learn. Connect. Grow."
                               data-ar="تعلّم. تواصل. تطوّر."
                               data-zh="学习 · 连接 · 成长">
                                Learn. Connect. Grow.
                            </p>

                        </div>

                    </div>

                    <div class="about-image-decoration"></div>

                </div>

            </div>


             <div class="col-lg-6">

                <div class="about-content">

                    <div class="about-eyebrow">

                        <span></span>

                        <p data-en="WHO WE ARE"
                           data-ar="من نحن"
                           data-zh="关于我们">
                            WHO WE ARE
                        </p>

                    </div>


                    <h2 class="about-title">

                        <span data-en="Connecting People"
                              data-ar="نربط الناس"
                              data-zh="连接人与世界">
                            Connecting People
                        </span>

                        <span class="highlight"
                              data-en="Through Arabic Learning"
                              data-ar="من خلال تعلم العربية"
                              data-zh="通过阿拉伯语学习">
                            Through Arabic Learning
                        </span>

                    </h2>


                    <p class="about-description"
                       data-en="EduMentra is an education and Training centre based in Cairo, Egypt, specialising in Arabic language education for non-native speakers. We help learners from different backgrounds develop their Arabic skills and connect with the language and its culture."
                       data-ar="إيديومنترا مركز للتعليم والتطوير مقره القاهرة، مصر، متخصص في تعليم اللغة العربية لغير الناطقين بها. نساعد المتعلمين من مختلف الخلفيات على تطوير مهاراتهم في اللغة العربية والتواصل مع اللغة وثقافتها."
                       data-zh="EduMentra 是一家位于埃及开罗的教育与发展中心，专注于为非阿拉伯语母语者提供阿拉伯语教育。我们帮助来自不同背景的学习者提升阿拉伯语能力，并深入了解阿拉伯语言及其文化。">

                        EduMentra is an education and Training centre
                        based in Cairo, Egypt, specialising in Arabic
                        language education for non-native speakers. We help
                        learners from different backgrounds develop their
                        Arabic skills and connect with the language and its culture.

                    </p>


                    <p class="about-description"
                       data-en="From Modern Standard Arabic to Egyptian Colloquial Arabic, our learning experiences combine practical language skills, cultural understanding, and personalised support to help learners use Arabic in real-life situations."
                       data-ar="من العربية الفصحى الحديثة إلى اللهجة المصرية، تجمع تجاربنا التعليمية بين المهارات اللغوية العملية والفهم الثقافي والدعم المخصص لمساعدة المتعلمين على استخدام العربية في مواقف الحياة اليومية."
                       data-zh="从现代标准阿拉伯语到埃及方言，我们的学习体验融合实用语言技能、文化理解和个性化支持，帮助学习者在真实生活场景中使用阿拉伯语。">

                        From Modern Standard Arabic to Egyptian Colloquial
                        Arabic, our learning experiences combine practical
                        language skills, cultural understanding, and
                        personalised support to help learners use Arabic
                        in real-life situations.

                    </p>


                     <div class="about-highlights">


                        <div class="about-highlight">

                            <div class="highlight-icon">
                                <i class="fas fa-language"></i>
                            </div>

                            <div>

                                <h4 data-en="Arabic Language Learning"
                                    data-ar="تعلم اللغة العربية"
                                    data-zh="阿拉伯语学习">
                                    Arabic Language Learning
                                </h4>

                            </div>

                        </div>


                        <div class="about-highlight">

                            <div class="highlight-icon">
                                <i class="fas fa-comments"></i>
                            </div>

                            <div>

                                <h4 data-en="Everyday Communication"
                                    data-ar="التواصل في الحياة اليومية"
                                    data-zh="日常交流">
                                    Everyday Communication
                                </h4>

                            </div>

                        </div>


                        <div class="about-highlight">

                            <div class="highlight-icon">
                                <i class="fas fa-globe-africa"></i>
                            </div>

                            <div>

                                <h4 data-en="Cultural Experiences"
                                    data-ar="التجارب الثقافية"
                                    data-zh="文化体验">
                                    Cultural Experiences
                                </h4>

                            </div>

                        </div>


                        <div class="about-highlight">

                            <div class="highlight-icon">
                                <i class="fas fa-laptop-house"></i>
                            </div>

                            <div>

                                <h4 data-en="Online & On-site Learning"
                                    data-ar="التعلم أونلاين وحضورياً"
                                    data-zh="在线与线下学习">
                                    Online & On-site Learning
                                </h4>

                            </div>

                        </div>


                    </div>


                     <a href="about-us.html" class="about-btn">

                        <i class="fas fa-arrow-left"></i>

                        <span data-en="Discover Our Story"
                              data-ar="اكتشف قصتنا"
                              data-zh="了解我们的故事">
                            Discover Our Story
                        </span>

                        <i class="fas fa-arrow-right"></i>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="programs-section" id="programs">

    <div class="container">

        <div class="programs-header">

            <div class="section-eyebrow">
                <span></span>

                <p data-en="HOW YOU CAN LEARN"
                   data-ar="طرق التعلم لدينا"
                   data-zh="我们的学习方式">
                    HOW YOU CAN LEARN
                </p>
            </div>

            <div class="programs-heading">

                <h2 data-en="Choose How You Want to Learn Arabic"
                    data-ar="اختر الطريقة المناسبة لك لتعلم العربية"
                    data-zh="选择适合您的阿拉伯语学习方式">
                    Choose How You Want to Learn Arabic
                </h2>

                <p data-en="At EduMentra, we make Arabic learning accessible through flexible learning options. Join us at our Cairo centre, study online from anywhere, or develop your skills as an educator."
                   data-ar="في إديو منترا، نجعل تعلم اللغة العربية متاحاً من خلال خيارات تعليمية مرنة. انضم إلينا في مركزنا بالقاهرة، أو ادرس عبر الإنترنت من أي مكان، أو طور مهاراتك كمعلم."
                   data-zh="在 EduMentra，我们通过灵活的学习方式让阿拉伯语学习更加便捷。您可以在开罗学习中心参加课程，也可以随时随地在线学习，或提升自己的教育教学能力。">

                    At EduMentra, we make Arabic learning accessible through
                    flexible learning options. Join us at our Cairo centre,
                    study online from anywhere, or develop your skills as an educator.

                </p>

            </div>

        </div>


        <div class="row g-4">

              @forelse ($programs as $program)
                 <div class="col-lg-4 col-md-6">

                <div class="program-card">

                    <div class="program-image">

                        <img src="{{ asset('storage/'.$program->picture) }}"
                            alt="{{ $program->name }}">

                        <span class="program-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>

                        <div class="program-icon">
                            <i class="fas fa-school"></i>
                        </div>

                    </div>


                    <div class="program-content">

                        <span class="program-category">{{ $program->tag }}</span>

                        <h3>{{ $program->name }}</h3>

                        <p>{{ $program->description }}</p>


                        <a href="{{ route('frontend.courses') }}" class="program-link">

                            <i class="fas fa-arrow-left"></i>

                                                        <span>اكتشف البرنامج</span>

                            <i class="fas fa-arrow-right"></i>

                        </a>

                    </div>

                </div>

                </div>
            @empty
                <div class="col-12">
                    <p>لا توجد برامج متاحة حاليًا.</p>
                </div>
            @endforelse

        </div>



        <div class="programs-footer">

            <p data-en="Your journey. Your goals. Your way to grow."
               data-ar="رحلتك. أهدافك. وطريقتك نحو التطور."
               data-zh="您的旅程，您的目标，您的成长之路。">

                Your journey. Your goals. Your way to grow.

            </p>

        </div>

    </div>

</section>



<section class="learning-paths-section" id="learningPaths">

    <div class="container">

         <div class="learning-paths-header">

            <div class="section-eyebrow">
                <span></span>

                <p data-en="EXPLORE OUR COURSES"
                   data-ar="اكتشف برامجنا التعليمية"
                   data-zh="探索我们的课程">
                    EXPLORE OUR COURSES
                </p>
            </div>

            <h2 data-en="Find Your Arabic Learning Path"
                data-ar="اكتشف مسارك المناسب لتعلم العربية"
                data-zh="找到适合您的阿拉伯语学习路径">
                Find Your Arabic Learning Path
            </h2>

            <p data-en="Whether you want to master formal Arabic, speak like a native, improve your Quran recitation, or use Arabic professionally, explore a learning path that matches your goals."
               data-ar="سواء كنت ترغب في إتقان العربية الفصحى، أو التحدث باللهجة المصرية، أو تحسين تلاوتك للقرآن، أو استخدام العربية في العمل، اكتشف المسار الذي يناسب أهدافك."
               data-zh="无论您希望掌握标准阿拉伯语、像当地人一样交流、提升古兰经诵读水平，还是在职业领域使用阿拉伯语，都可以找到适合自己的学习路径。">

                Whether you want to master formal Arabic, speak like a native,
                improve your Quran recitation, or use Arabic professionally,
                explore a learning path that matches your goals.

            </p>

        </div>


         <div class="row g-4">

            @if ($courses->isNotEmpty())
                @foreach ($courses as $course)
                    <div class="col-lg-6 col-md-6">
                        <div class="learning-path-card">
                            <div class="learning-path-image">
                                <img src="{{ asset('storage/'.$course->program->picture) }}"
                                     alt="{{ $course->program->name }}">

                                <span class="learning-path-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="learning-path-image-overlay"></div>

                                <span class="learning-path-tag">
                                    {{ $course->program->tag }}
                                </span>
                            </div>

                            <div class="learning-path-content">
                                <div class="learning-path-icon">
                                    <i class="fas fa-book-open"></i>
                                </div>

                                <h3>{{ $course->program->name }}</h3>
                                <p>{{ $course->second_description }}</p>

                                <div class="learning-path-meta">
                                    <span>
                                        <i class="fas fa-graduation-cap"></i>
                                        {{ $course->number_of_levels }} مستويات
                                    </span>

                                    <span>
                                        <i class="fas fa-clock"></i>
                                        {{ $course->durationLabel() }}
                                    </span>
                                </div>

                                <a href="{{ route('frontend.courses') }}" class="learning-path-btn">
                                    <span>اكتشف الكورس</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else

             <div class="col-lg-6 col-md-6">

                <div class="learning-path-card">

                    <div class="learning-path-image">

                        <img src="{{ Vite::asset('resources/images/path-1.jpg') }}"
                             alt="Modern Standard Arabic language learning">

                        <span class="learning-path-number">01</span>

                        <div class="learning-path-image-overlay"></div>

                        <span class="learning-path-tag"
                              data-en="FOUNDATION & FLUENCY"
                              data-ar="التأسيس والطلاقة"
                              data-zh="基础与流利表达">
                            FOUNDATION & FLUENCY
                        </span>
                    </div>


                    <div class="learning-path-content">

                        <div class="learning-path-icon">
                            <i class="fas fa-book-open"></i>
                        </div>

                        <h3 data-en="Modern Standard Arabic"
                            data-ar="العربية الفصحى الحديثة"
                            data-zh="现代标准阿拉伯语">
                            Modern Standard Arabic
                        </h3>

                        <p data-en="Build a strong foundation in Arabic through reading, writing, listening, and speaking. Develop the skills you need to understand formal Arabic in education, media, and everyday contexts."
                           data-ar="ابنِ أساساً قوياً في اللغة العربية من خلال القراءة والكتابة والاستماع والتحدث. طور المهارات اللازمة لفهم العربية الفصحى واستخدامها في التعليم والإعلام ومختلف المواقف."
                           data-zh="通过阅读、写作、听力和口语建立扎实的阿拉伯语基础，提升在教育、媒体和日常正式场景中理解和使用标准阿拉伯语的能力。">

                            Build a strong foundation in Arabic through
                            reading, writing, listening, and speaking.
                            Develop the skills you need to understand
                            formal Arabic in education, media, and
                            everyday contexts.

                        </p>

                        <div class="learning-path-meta">

                            <span>
                                <i class="fas fa-graduation-cap"></i>

                                <span data-en="All Levels"
                                      data-ar="جميع المستويات"
                                      data-zh="所有级别">
                                    All Levels
                                </span>
                            </span>

                            <span>
                                <i class="fas fa-globe"></i>

                                <span data-en="Online & On-site"
                                      data-ar="أونلاين وحضوري"
                                      data-zh="在线与线下">
                                    Online & On-site
                                </span>
                            </span>

                        </div>

                        <a href="course-details.html"
                           class="learning-path-btn">
                            <span data-en="Explore Course"
                                  data-ar="اكتشف الكورس"
                                  data-zh="了解课程">
                                Explore Course
                            </span>
 <i class="fas fa-arrow-left"></i>

                            <i class="fas fa-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>


             <div class="col-lg-6 col-md-6">

                <div class="learning-path-card">

                    <div class="learning-path-image">

                        <img src="{{ Vite::asset('resources/images/path-2.jpg') }}"
                             alt="Egyptian Colloquial Arabic learning and Egyptian culture">

                        <span class="learning-path-number">02</span>

                        <div class="learning-path-image-overlay"></div>

                        <span class="learning-path-tag"
                              data-en="SPEAK LIKE A native"
                              data-ar="تحدث مثل أهل مصر"
                              data-zh="像当地人一样交流">
                            SPEAK LIKE A native
                        </span>

                    </div>


                    <div class="learning-path-content">

                        <div class="learning-path-icon">
                            <i class="fas fa-comments"></i>
                        </div>

                        <h3 data-en="Egyptian Colloquial Arabic"
                            data-ar="العامية المصرية"
                            data-zh="埃及阿拉伯语">
                            Egyptian Colloquial Arabic
                        </h3>

                        <p data-en="Learn the Egyptian dialect and communicate naturally in real-life situations. Practice everyday conversations, useful expressions, and listening skills while discovering Egyptian culture."
                           data-ar="تعلم اللهجة المصرية وتواصل بطلاقة في مواقف الحياة اليومية. تدرب على المحادثات والتعبيرات الشائعة ومهارات الاستماع، واكتشف الثقافة المصرية."
                           data-zh="学习埃及方言，在真实生活场景中自然交流。练习日常对话、常用表达和听力技能，同时了解埃及文化。">

                            Learn the Egyptian dialect and communicate
                            naturally in real-life situations. Practice
                            everyday conversations, useful expressions,
                            and listening skills while discovering
                            Egyptian culture.

                        </p>

                        <div class="learning-path-meta">

                            <span>
                                <i class="fas fa-graduation-cap"></i>

                                <span data-en="All Levels"
                                      data-ar="جميع المستويات"
                                      data-zh="所有级别">
                                    All Levels
                                </span>
                            </span>

                            <span>
                                <i class="fas fa-globe"></i>

                                <span data-en="Online & On-site"
                                      data-ar="أونلاين وحضوري"
                                      data-zh="在线与线下">
                                    Online & On-site
                                </span>
                            </span>

                        </div>

                        <a href="course-details.html"
                           class="learning-path-btn">
                            <span data-en="Explore Course"
                                  data-ar="اكتشف الكورس"
                                  data-zh="了解课程">
                                Explore Course
                            </span>
 <i class="fas fa-arrow-left"></i>

                            <i class="fas fa-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>


             <div class="col-lg-6 col-md-6">

                <div class="learning-path-card">

                    <div class="learning-path-image">

                        <img src="{{ Vite::asset('resources/images/path-3.jpg') }}"
                             alt="Quran recitation and Tajweed learning">

                        <span class="learning-path-number">03</span>

                        <div class="learning-path-image-overlay"></div>

                        <span class="learning-path-tag"
                              data-en="RECITATION & PRONUNCIATION"
                              data-ar="التلاوة وأحكام التجويد"
                              data-zh="诵读与发音">
                            RECITATION & PRONUNCIATION
                        </span>

                    </div>


                    <div class="learning-path-content">

                        <div class="learning-path-icon">
                            <i class="fas fa-book-quran"></i>
                        </div>

                        <h3 data-en="Quran & Tajweed"
                            data-ar="القرآن الكريم والتجويد"
                            data-zh="古兰经与诵读规则">
                            Quran & Tajweed
                        </h3>

                        <p data-en="Develop your Quran recitation skills through guided learning focused on pronunciation, articulation points, and the fundamentals of Tajweed, at a pace that suits your level."
                           data-ar="طور مهاراتك في تلاوة القرآن الكريم من خلال تعلم موجه يركز على النطق الصحيح ومخارج الحروف وأساسيات أحكام التجويد، وفقاً لمستواك وسرعتك في التعلم."
                           data-zh="通过有指导的学习提升古兰经诵读能力，重点掌握正确发音、发音部位和泰吉威德基础知识，并根据您的水平安排学习进度。">

                            Develop your Quran recitation skills through
                            guided learning focused on pronunciation,
                            articulation points, and the fundamentals
                            of Tajweed, at a pace that suits your level.

                        </p>

                        <div class="learning-path-meta">

                            <span>
                                <i class="fas fa-graduation-cap"></i>

                                <span data-en="Beginner Friendly"
                                      data-ar="مناسب للمبتدئين"
                                      data-zh="适合初学者">
                                    Beginner Friendly
                                </span>
                            </span>

                             <span>
                                <i class="fas fa-globe"></i>

                                <span data-en="Online & On-site"
                                      data-ar="أونلاين وحضوري"
                                      data-zh="在线与线下">
                                    Online & On-site
                                </span>
                            </span>

                        </div>

                        <a href="course-details.html"
                           class="learning-path-btn">
                            <span data-en="Explore Course"
                                  data-ar="اكتشف الكورس"
                                  data-zh="了解课程">
                                Explore Course
                            </span>
 <i class="fas fa-arrow-left"></i>

                            <i class="fas fa-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>


             <div class="col-lg-6 col-md-6">

                <div class="learning-path-card">

                    <div class="learning-path-image">

                        <img src="{{ Vite::asset('resources/images/path-4.jpg') }}"
                             alt="Professional Arabic communication in a business environment">

                        <span class="learning-path-number">04</span>

                        <div class="learning-path-image-overlay"></div>

                        <span class="learning-path-tag"
                              data-en="ARABIC FOR PROFESSIONALS"
                              data-ar="العربية للمهنيين"
                              data-zh="职场阿拉伯语">
                            ARABIC FOR PROFESSIONALS
                        </span>

                    </div>


                    <div class="learning-path-content">

                        <div class="learning-path-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>

                        <h3 data-en="Business Arabic"
                            data-ar="العربية للأعمال"
                            data-zh="商务阿拉伯语">
                            Business Arabic
                        </h3>

                        <p data-en="Explore Arabic communication in professional settings, including workplace vocabulary, business conversations, formal expressions, and practical language skills for professional interactions."
                           data-ar="اكتشف استخدام اللغة العربية في بيئة العمل، بما يشمل مفردات الأعمال والمحادثات المهنية والتعبيرات الرسمية والمهارات اللغوية العملية للتواصل في المجال المهني."
                           data-zh="探索职场中的阿拉伯语交流，包括工作场所词汇、商务对话、正式表达以及专业沟通所需的实用语言技能。">

                            Explore Arabic communication in professional
                            settings, including workplace vocabulary,
                            business conversations, formal expressions,
                            and practical language skills for professional
                            interactions.

                        </p>

                        <div class="learning-path-meta">

                            <span>
                                <i class="fas fa-graduation-cap"></i>

                                <span data-en="Professional Focus"
                                      data-ar="تركيز مهني"
                                      data-zh="职业导向">
                                    Professional Focus
                                </span>
                            </span>

                            <span>
                                <i class="fas fa-globe"></i>

                                <span data-en="Online & On-site"
                                      data-ar="أونلاين وحضوري"
                                      data-zh="在线与线下">
                                    Online & On-site
                                </span>
                            </span>
                        </div>

                        <a href="course-details.html"
                           class="learning-path-btn">

                            <span data-en="Explore Course"
                                  data-ar="اكتشف الكورس"
                                  data-zh="了解课程">
                                Explore Course
                            </span>
                            <i class="fas fa-arrow-left"></i>
                            <i class="fas fa-arrow-right"></i>

                        </a>

                    </div>

                </div>

                @endif
            </div>

        </div>

    </div>

</section>



<section class="why-section" id="why-us">

    <div class="container">

        <div class="why-layout">

            <!-- INTRO -->
            <div class="why-intro">

                <div class="why-eyebrow">

                    <span></span>

                    <p data-en="WHY LEARN WITH EDUMENTRA?"
                       data-ar="لماذا تتعلم مع إديو منترا؟"
                       data-zh="为什么选择 EduMentra？">
                        WHY LEARN WITH EDUMENTRA?
                    </p>

                </div>


                <h2>

                    <p data-en="Learn Arabic."
                       data-ar="تعلم العربية."
                       data-zh="学习阿拉伯语。">
                        Learn Arabic.
                    </p>

                    <span data-en="Experience More."
                          data-ar="واكتشف المزيد."
                          data-zh="探索更多可能。">
                        Experience More.

                    </span>

                </h2>


                <p class="why-description"
                   data-en="Learning Arabic is more than memorising words and grammar. At EduMentra, we help non-native speakers build practical language skills, communicate with confidence, and discover the richness of Arabic and Egyptian culture through engaging learning experiences."
                   data-ar="تعلم اللغة العربية يتجاوز حفظ الكلمات والقواعد. في إديو منترا، نساعد غير الناطقين بالعربية على اكتساب مهارات لغوية عملية والتواصل بثقة واكتشاف ثراء الثقافة العربية والمصرية من خلال تجارب تعليمية تفاعلية."
                   data-zh="学习阿拉伯语不仅仅是记忆词汇和语法。在 EduMentra，我们帮助非阿拉伯语母语者掌握实用语言技能、自信交流，并通过丰富的学习体验探索阿拉伯文化和埃及文化。">

                    Learning Arabic is more than memorising words and grammar.
                    At EduMentra, we help non-native speakers build practical
                    language skills, communicate with confidence, and discover
                    the richness of Arabic and Egyptian culture through engaging
                    learning experiences.

                </p>


                <a href="about-us.html" class="why-cta">

                    <i class="fas fa-arrow-left"></i>

                    <span data-en="Discover Our Approach"
                          data-ar="اكتشف أسلوبنا"
                          data-zh="了解我们的教学理念">
                        Discover Our Approach
                    </span>
                    <i class="fas fa-arrow-right"></i>

                </a>


                <div class="why-bottom-note">

                    <i class="fas fa-quote-left"></i>

                    <span data-en="Learn. Connect. Grow."
                          data-ar="تعلّم. تواصل. تطوّر."
                          data-zh="学习 · 连接 · 成长">
                        Learn. Connect. Grow.
                    </span>

                </div>

            </div>


             <div class="why-features">


                 <div class="why-card">

                    <div class="why-card-top">

                        <span class="why-card-number">01</span>

                        <div class="why-card-icon">
                            <i class="fas fa-user-check"></i>
                        </div>

                    </div>


                    <h3 data-en="Personalised Arabic Learning"
                        data-ar="تعلم العربية وفق احتياجاتك"
                        data-zh="个性化阿拉伯语学习">
                        Personalised Arabic Learning
                    </h3>


                    <p data-en="Every learner has different goals and starting points. Our learning paths are designed around your Arabic level, learning objectives, and individual needs."
                       data-ar="لكل متعلم أهداف ومستوى مختلف. لذلك نصمم مسارات التعلم وفق مستواك في اللغة العربية وأهدافك التعليمية واحتياجاتك الفردية."
                       data-zh="每位学习者都有不同的目标和起点。我们的学习路径根据您的阿拉伯语水平、学习目标和个人需求进行设计。">

                        Every learner has different goals and starting points.
                        Our learning paths are designed around your Arabic level,
                        learning objectives, and individual needs.

                    </p>

                </div>


                 <div class="why-card">

                    <div class="why-card-top">

                        <span class="why-card-number">02</span>

                        <div class="why-card-icon">
                            <i class="fas fa-comments"></i>
                        </div>

                    </div>


                    <h3 data-en="Practical Language Skills"
                        data-ar="مهارات لغوية عملية"
                        data-zh="实用语言技能">
                        Practical Language Skills
                    </h3>


                    <p data-en="Go beyond textbooks with interactive lessons and practical activities that help you improve speaking, listening, reading, and writing for real-life communication."
                       data-ar="تجاوز التعلم النظري من خلال دروس تفاعلية وأنشطة عملية تساعدك على تطوير مهارات التحدث والاستماع والقراءة والكتابة للتواصل في الحياة الواقعية."
                       data-zh="通过互动课程和实践活动，超越课本学习，提升口语、听力、阅读和写作能力，让您能够在真实生活中进行交流。">

                        Go beyond textbooks with interactive lessons and
                        practical activities that help you improve speaking,
                        listening, reading, and writing for real-life communication.

                    </p>

                </div>


                 <div class="why-card">

                    <div class="why-card-top">

                        <span class="why-card-number">03</span>

                        <div class="why-card-icon">
                            <i class="fas fa-globe-africa"></i>
                        </div>

                    </div>


                    <h3 data-en="Arabic Language & Culture"
                        data-ar="اللغة العربية والثقافة"
                        data-zh="阿拉伯语言与文化">
                        Arabic Language & Culture
                    </h3>


                    <p data-en="Discover the connection between language and culture. Explore Arabic expressions, Egyptian traditions, and cultural contexts that make communication more meaningful."
                       data-ar="اكتشف العلاقة بين اللغة والثقافة. تعرف على التعبيرات العربية والعادات المصرية والسياقات الثقافية التي تجعل التواصل أكثر عمقًا ومعنى."
                       data-zh="探索语言与文化之间的联系，了解阿拉伯语表达、埃及传统和文化背景，让交流更加自然且富有意义。">

                        Discover the connection between language and culture.
                        Explore Arabic expressions, Egyptian traditions, and
                        cultural contexts that make communication more meaningful.

                    </p>

                </div>


                 <div class="why-card">

                    <div class="why-card-top">

                        <span class="why-card-number">04</span>

                        <div class="why-card-icon">
                            <i class="fas fa-laptop-house"></i>
                        </div>

                    </div>


                    <h3 data-en="Flexible Learning Options"
                        data-ar="خيارات تعلم مرنة"
                        data-zh="灵活的学习方式">
                        Flexible Learning Options
                    </h3>


                    <p data-en="Learn Arabic in a way that fits your lifestyle. Join our on-site classes in Cairo or study online from anywhere, with learning options designed around your schedule."
                       data-ar="تعلم اللغة العربية بالطريقة التي تناسب أسلوب حياتك. انضم إلى فصولنا الحضورية في القاهرة أو ادرس عبر الإنترنت من أي مكان، من خلال خيارات تعليمية تناسب وقتك."
                       data-zh="选择适合您生活方式的阿拉伯语学习方式。您可以参加我们在开罗的线下课程，也可以随时随地在线学习。">

                        Learn Arabic in a way that fits your lifestyle.
                        Join our on-site classes in Cairo or study online
                        from anywhere, with learning options designed
                        around your schedule.

                    </p>

                </div>


            </div>

        </div>


         <div class="why-footer">

            <span></span>

            <p data-en="Helping learners turn Arabic into a language of connection and opportunity."
               data-ar="نساعد المتعلمين على جعل اللغة العربية وسيلة للتواصل وفتح آفاق جديدة."
               data-zh="帮助学习者让阿拉伯语成为连接彼此、创造机遇的桥梁。">

                Helping learners turn Arabic into a language of
                connection and opportunity.

            </p>

            <span></span>

        </div>

    </div>

</section>



<section class="faq-section" id="faq">
    <div class="container">
        <div class="row align-items-start g-4">

            <div class="col-lg-5">
                <div class="faq-intro">
                    <div class="faq-eyebrow">
                        <span></span>
                        <p data-en="ARABIC LEARNING FAQ"
                           data-ar="أسئلة شائعة حول تعلم العربية"
                           data-zh="阿拉伯语学习常见问题">
                            ARABIC LEARNING FAQ
                        </p>
                    </div>

                    <h2 data-en="Your Arabic Learning Questions, Answered"
                        data-ar="إجابات عن أسئلتك حول تعلم العربية"
                        data-zh="解答您关于阿拉伯语学习的疑问">
                        Your Arabic Learning Questions, Answered
                    </h2>

                    <p data-en="Explore answers to common questions about Arabic courses for non-native speakers, learning options, course types, and how to start your journey with EduMentra."
                       data-ar="اكتشف إجابات الأسئلة الشائعة حول دورات اللغة العربية لغير الناطقين بها، وأنظمة التعلم، وأنواع البرامج، وكيفية بدء رحلتك مع إديو منترا."
                       data-zh="了解有关非阿拉伯语母语者阿拉伯语课程、学习方式、课程类型以及如何开启 EduMentra 学习之旅的常见问题。">
                        Explore answers to common questions about Arabic courses for
                        non-native speakers, learning options, course types, and how
                        to start your journey with EduMentra.
                    </p>

                    <div class="faq-contact">
                        <div class="faq-contact-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div>
                            <h4 data-en="Need more information?"
                                data-ar="هل تحتاج إلى مزيد من المعلومات؟"
                                data-zh="需要了解更多信息吗？">
                                Need more information?
                            </h4>
                            <a href="contact.html"
                               data-en="Talk to our team"
                               data-ar="تواصل مع فريقنا"
                               data-zh="联系我们的团队">
                                Talk to our team
                            </a>
                        </div>
                        <i class="fas fa-arrow-up-right-from-square faq-contact-arrow"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="faq-list">

                     <div class="faq-item active">
                        <button class="faq-question" aria-expanded="true" type="button">
                            <span class="faq-question-number">01</span>
                            <span class="faq-question-text"
                                  data-en="What are Arabic courses for non-native speakers?"
                                  data-ar="ما هي دورات اللغة العربية لغير الناطقين بها؟"
                                  data-zh="什么是面向非阿拉伯语母语者的阿拉伯语课程？">
                                What are Arabic courses for non-native speakers?
                            </span>
                            <span class="faq-toggle">
                                <i class="fas fa-minus"></i>
                            </span>
                        </button>

                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                <p data-en="Arabic courses for non-native speakers are designed for learners whose first language is not Arabic. They help students develop reading, writing, listening, and speaking skills through structured lessons and practical learning activities. At EduMentra, learning paths can be explored according to your goals and preferred learning format."
                                   data-ar="دورات اللغة العربية لغير الناطقين بها مخصصة للمتعلمين الذين ليست العربية لغتهم الأم. وتهدف إلى تطوير مهارات القراءة والكتابة والاستماع والتحدث من خلال دروس منظمة وأنشطة تطبيقية. في إديو منترا، يمكنك استكشاف المسار التعليمي الذي يناسب أهدافك وطريقة التعلم المفضلة لديك."
                                   data-zh="面向非阿拉伯语母语者的阿拉伯语课程，专为母语不是阿拉伯语的学习者设计。课程通过系统教学和实践活动，帮助学生提升阅读、写作、听力和口语能力。在 EduMentra，您可以根据自己的目标和学习方式选择合适的学习路径。">
                                    Arabic courses for non-native speakers are designed
                                    for learners whose first language is not Arabic.
                                    They help students develop reading, writing, listening,
                                    and speaking skills through structured lessons and
                                    practical learning activities. At EduMentra, learning
                                    paths can be explored according to your goals and
                                    preferred learning format.
                                </p>
                            </div>
                        </div>
                    </div>

                     <div class="faq-item">
                        <button class="faq-question" aria-expanded="false" type="button">
                            <span class="faq-question-number">02</span>
                            <span class="faq-question-text"
                                  data-en="What is the difference between Modern Standard Arabic and Egyptian Arabic?"
                                  data-ar="ما الفرق بين اللغة العربية الفصحى والعامية المصرية؟"
                                  data-zh="现代标准阿拉伯语和埃及阿拉伯语有什么区别？">
                                What is the difference between Modern Standard Arabic and Egyptian Arabic?
                            </span>
                            <span class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>

                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                <p data-en="Modern Standard Arabic (Fusha) is widely used in formal writing, education, news, and official communication across the Arab world. Egyptian Colloquial Arabic is commonly used in everyday conversations in Egypt. The right choice depends on whether your goals are academic, professional, cultural, or focused on daily communication."
                                   data-ar="تُستخدم اللغة العربية الفصحى على نطاق واسع في الكتابة الرسمية والتعليم والأخبار والتواصل الرسمي في العالم العربي. أما العامية المصرية فتُستخدم بشكل شائع في المحادثات اليومية داخل مصر. ويعتمد اختيار النوع المناسب على أهدافك، سواء كانت أكاديمية أو مهنية أو ثقافية أو مرتبطة بالتواصل اليومي."
                                   data-zh="现代标准阿拉伯语（Fusha）广泛用于阿拉伯世界的正式写作、教育、新闻和官方交流。埃及阿拉伯语则主要用于埃及的日常对话。选择哪种课程取决于您的学习目标，例如学术、职业、文化交流或日常沟通。">
                                    Modern Standard Arabic (Fusha) is widely used in
                                    formal writing, education, news, and official
                                    communication across the Arab world. Egyptian
                                    Colloquial Arabic is commonly used in everyday
                                    conversations in Egypt. The right choice depends
                                    on whether your goals are academic, professional,
                                    cultural, or focused on daily communication.
                                </p>
                            </div>
                        </div>
                    </div>

                     <div class="faq-item">
                        <button class="faq-question" aria-expanded="false" type="button">
                            <span class="faq-question-number">03</span>
                            <span class="faq-question-text"
                                  data-en="Can I learn Arabic online from another country?"
                                  data-ar="هل يمكنني تعلم اللغة العربية عبر الإنترنت من خارج مصر؟"
                                  data-zh="我可以在其他国家在线学习阿拉伯语吗？">
                                Can I learn Arabic online from another country?
                            </span>
                            <span class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>

                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                <p data-en="Yes. EduMentra offers online learning options, allowing learners to explore Arabic language programmes from outside Egypt. You can contact our team to discuss your learning goals, preferred programme, and available options."
                                   data-ar="نعم، تقدم إديو منترا خيارات للتعلم عبر الإنترنت، مما يتيح للمتعلمين من خارج مصر استكشاف برامج تعليم اللغة العربية. يمكنك التواصل مع فريقنا لمناقشة أهدافك التعليمية والبرنامج المناسب والخيارات المتاحة."
                                   data-zh="可以。EduMentra 提供在线学习方式，让埃及以外的学习者也能了解并参加阿拉伯语课程。您可以联系我们的团队，讨论您的学习目标、课程需求和可选方案。">
                                    Yes. EduMentra offers online learning options,
                                    allowing learners to explore Arabic language
                                    programmes from outside Egypt. You can contact
                                    our team to discuss your learning goals, preferred
                                    programme, and available options.
                                </p>
                            </div>
                        </div>
                    </div>

                     <div class="faq-item">
                        <button class="faq-question" aria-expanded="false" type="button">
                            <span class="faq-question-number">04</span>
                            <span class="faq-question-text"
                                  data-en="Can complete beginners join Arabic courses?"
                                  data-ar="هل يمكن للمبتدئين تمامًا الالتحاق بدورات اللغة العربية؟"
                                  data-zh="完全没有基础的初学者可以参加阿拉伯语课程吗？">
                                Can complete beginners join Arabic courses?
                            </span>
                            <span class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>

                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                <p data-en="Yes. You do not need previous Arabic knowledge to explore beginner learning options. Your starting level, learning goals, and areas of interest can help determine a suitable learning path. Contact our team to discuss where to begin."
                                   data-ar="نعم، لا تحتاج إلى معرفة سابقة باللغة العربية لاستكشاف خيارات التعلم للمبتدئين. يساعد تحديد مستواك الحالي وأهدافك واهتماماتك في اختيار المسار التعليمي المناسب. تواصل مع فريقنا لمعرفة نقطة البداية المناسبة لك."
                                   data-zh="可以。即使您之前没有学习过阿拉伯语，也可以了解适合初学者的课程。您的当前水平、学习目标和兴趣将有助于确定合适的学习路径。欢迎联系我们，了解如何开始。">
                                    Yes. You do not need previous Arabic knowledge
                                    to explore beginner learning options. Your starting
                                    level, learning goals, and areas of interest can
                                    help determine a suitable learning path. Contact
                                    our team to discuss where to begin.
                                </p>
                            </div>
                        </div>
                    </div>

                     <div class="faq-item">
                        <button class="faq-question" aria-expanded="false" type="button">
                            <span class="faq-question-number">05</span>
                            <span class="faq-question-text"
                                  data-en="Where can I take on-site Arabic classes in Cairo?"
                                  data-ar="أين يمكنني حضور دروس اللغة العربية في القاهرة؟"
                                  data-zh="我可以在哪里参加开罗的线下阿拉伯语课程？">
                                Where can I take on-site Arabic classes in Cairo?
                            </span>
                            <span class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>

                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                <p data-en="EduMentra is based in Cairo, Egypt, and offers on-site learning options at its learning centre. Contact our team to confirm the centre location, programme availability, and arrangements before planning your visit."
                                   data-ar="تقع إديو منترا في القاهرة، مصر، وتوفر خيارات للتعلم الحضوري في مركزها التعليمي. يُرجى التواصل مع فريقنا لتأكيد موقع المركز وتوافر البرنامج والترتيبات المناسبة قبل التخطيط لزيارتك."
                                   data-zh="EduMentra 位于埃及开罗，并在学习中心提供线下学习选择。建议您在安排访问前联系我们，确认中心位置、课程安排及相关事宜。">
                                    EduMentra is based in Cairo, Egypt, and offers
                                    on-site learning options at its learning centre.
                                    Contact our team to confirm the centre location,
                                    programme availability, and arrangements before
                                    planning your visit.
                                </p>
                            </div>
                        </div>
                    </div>

                     <div class="faq-item">
                        <button class="faq-question" aria-expanded="false" type="button">
                            <span class="faq-question-number">06</span>
                            <span class="faq-question-text"
                                  data-en="Can I learn Quran recitation and Tajweed?"
                                  data-ar="هل يمكنني تعلم تلاوة القرآن الكريم والتجويد؟"
                                  data-zh="我可以学习《古兰经》诵读和诵读规则吗？">
                                Can I learn Quran recitation and Tajweed?
                            </span>
                            <span class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>

                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                <p data-en="EduMentra includes Quran and Tajweed among its learning areas. If you are interested in improving your Quran recitation or learning Tajweed rules, contact our team to ask about the available learning options and programme details."
                                   data-ar="تتضمن المجالات التعليمية لدى إديو منترا تعلم القرآن الكريم والتجويد. إذا كنت ترغب في تحسين تلاوتك أو تعلم أحكام التجويد، يمكنك التواصل مع فريقنا للاستفسار عن الخيارات التعليمية المتاحة وتفاصيل البرامج."
                                   data-zh="EduMentra 的学习领域包括《古兰经》学习和诵读规则。如果您希望提高《古兰经》诵读水平或学习 Tajweed 规则，请联系我们了解可选课程及具体安排。">
                                    EduMentra includes Quran and Tajweed among
                                    its learning areas. If you are interested in
                                    improving your Quran recitation or learning
                                    Tajweed rules, contact our team to ask about
                                    the available learning options and programme details.
                                </p>
                            </div>
                        </div>
                    </div>

                     <div class="faq-item">
                        <button class="faq-question" aria-expanded="false" type="button">
                            <span class="faq-question-number">07</span>
                            <span class="faq-question-text"
                                  data-en="How do I choose the right Arabic learning path?"
                                  data-ar="كيف أختار مسار تعلم اللغة العربية المناسب لي؟"
                                  data-zh="如何选择适合自己的阿拉伯语学习路径？">
                                How do I choose the right Arabic learning path?
                            </span>
                            <span class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>

                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                <p data-en="Start by considering why you want to learn Arabic. Modern Standard Arabic may suit academic and formal communication goals, while Egyptian Arabic is useful for everyday conversations in Egypt. Your interests, current level, and preferred learning format can also help you choose. Our team can help you explore the available options."
                                   data-ar="ابدأ بتحديد سبب رغبتك في تعلم اللغة العربية. قد تكون الفصحى مناسبة للأهداف الأكاديمية والتواصل الرسمي، بينما تفيد العامية المصرية في المحادثات اليومية داخل مصر. كما تساعد اهتماماتك ومستواك الحالي وطريقة التعلم المفضلة لديك في اختيار المسار المناسب. ويمكن لفريقنا مساعدتك في استكشاف الخيارات المتاحة."
                                   data-zh="首先考虑您学习阿拉伯语的目的。现代标准阿拉伯语适合学术和正式交流，而埃及阿拉伯语则有助于在埃及进行日常对话。您的兴趣、当前水平和偏好的学习方式也会帮助您做出选择。我们的团队可以协助您了解可选课程。">
                                    Start by considering why you want to learn Arabic.
                                    Modern Standard Arabic may suit academic and formal
                                    communication goals, while Egyptian Arabic is useful
                                    for everyday conversations in Egypt. Your interests,
                                    current level, and preferred learning format can
                                    also help you choose. Our team can help you explore
                                    the available options.
                                </p>
                            </div>
                        </div>
                    </div>

                     <div class="faq-item">
                        <button class="faq-question" aria-expanded="false" type="button">
                            <span class="faq-question-number">08</span>
                            <span class="faq-question-text"
                                  data-en="How can I enrol in an EduMentra programme?"
                                  data-ar="كيف يمكنني التسجيل في أحد برامج إديو منترا؟"
                                  data-zh="如何报名参加 EduMentra 的课程？">
                                How can I enrol in an EduMentra programme?
                            </span>
                            <span class="faq-toggle">
                                <i class="fas fa-plus"></i>
                            </span>
                        </button>


<div class="faq-answer">
    <div class="faq-answer-inner">
        <p data-en="You can start by contacting our team through the contact page or WhatsApp at"
           data-ar="يمكنك البدء بالتواصل مع فريقنا من خلال صفحة التواصل أو عبر واتساب على الرقم"
           data-zh="您可以通过联系页面或 WhatsApp 联系我们的团队，号码为">
            You can start by contacting our team through the contact page or WhatsApp at
        </p>

        <div class="d-flex justify-content-center align-items-center pb-3">
            <a href="https://wa.me/201130947464"
           target="_blank"
           rel="noopener noreferrer"
           class="faq-whatsapp-link">
            +20 113 094 7464
            <i class="fab fa-whatsapp"></i>
        </a>
        </div>
    </div>
</div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>



<section class="video-section" id="our-video">
    <div class="container">

        <div class="video-layout">

            <div class="video-content">

                <div class="video-eyebrow">
                    <span></span>
                    <p data-en="DISCOVER ARABIC WITH EDUMENTRA"
                       data-ar="اكتشف تعلم العربية مع إديو منترا"
                       data-zh="与 EduMentra 一起探索阿拉伯语">
                        DISCOVER ARABIC WITH EDUMENTRA
                    </p>
                </div>

                <h2>
                    <p data-en="Learn Arabic."
                          data-ar="تعلم اللغة العربية."
                          data-zh="学习阿拉伯语。">
                        Learn Arabic.
                    </p>
                    <span data-en="Connect with the World."
                          data-ar="وتواصل مع العالم."
                          data-zh="连接更广阔的世界。">
                        Connect with the World.
                    </span>
                </h2>

                <p data-en="Discover how EduMentra makes Arabic learning meaningful for non-native speakers. From Modern Standard Arabic to Egyptian Colloquial Arabic, explore learning experiences that build communication skills and connect you with Arabic language and culture."
                   data-ar="اكتشف كيف تجعل إديو منترا تعلم اللغة العربية تجربة هادفة لغير الناطقين بها. من اللغة العربية الفصحى إلى العامية المصرية، استكشف تجارب تعليمية تساعدك على تطوير مهارات التواصل والتعرف على اللغة والثقافة العربية."
                   data-zh="了解 EduMentra 如何为非阿拉伯语母语者提供有意义的阿拉伯语学习体验。从现代标准阿拉伯语到埃及口语，通过学习提升沟通能力，深入了解阿拉伯语言与文化。">
                    Discover how EduMentra makes Arabic learning meaningful
                    for non-native speakers. From Modern Standard Arabic to
                    Egyptian Colloquial Arabic, explore learning experiences
                    that build communication skills and connect you with
                    Arabic language and culture.
                </p>

                <div class="video-points">

                    <div>
                        <i class="fas fa-check"></i>
                        <span data-en="Arabic for non-native speakers"
                              data-ar="تعليم العربية لغير الناطقين بها"
                              data-zh="面向非阿拉伯语母语者的阿拉伯语教学">
                            Arabic for non-native speakers
                        </span>
                    </div>

                    <div>
                        <i class="fas fa-check"></i>
                        <span data-en="Modern Standard & Egyptian Arabic"
                              data-ar="العربية الفصحى والعامية المصرية"
                              data-zh="现代标准阿拉伯语与埃及阿拉伯语">
                            Modern Standard & Egyptian Arabic
                        </span>
                    </div>

                    <div>
                        <i class="fas fa-check"></i>
                        <span data-en="Online and on-site learning options"
                              data-ar="خيارات التعلم عبر الإنترنت والحضور"
                              data-zh="在线与线下学习选择">
                            Online and on-site learning options
                        </span>
                    </div>

                </div>

                <a href="contact.html" class="video-cta">
                    <i class="fas fa-arrow-left"></i>
                    <span data-en="Start Learning Arabic"
                          data-ar="ابدأ تعلم العربية"
                          data-zh="开始学习阿拉伯语">
                        Start Learning Arabic
                    </span>
                    <i class="fas fa-arrow-right"></i>
                </a>

            </div>

            <div class="video-visual">

                <div class="video-frame">

                    <img src="{{ Vite::asset('resources/images/program-1.jpg') }}"
                         alt="Arabic language learning at EduMentra"
                         class="video-cover">

                    <div class="video-frame-overlay"></div>

                    <div class="video-frame-caption">
                        <span class="video-live-dot"></span>
                        <span data-en="YOUR ARABIC LEARNING JOURNEY"
                              data-ar="رحلتك في تعلم اللغة العربية"
                              data-zh="您的阿拉伯语学习之旅">
                            YOUR ARABIC LEARNING JOURNEY
                        </span>
                    </div>

                    <button class="video-play-btn"
                            id="openVideo"
                            type="button"
                            aria-label="Play EduMentra introduction video">

                        <span class="play-btn-ring"></span>

                        <span class="play-btn-circle">
                            <i class="fas fa-play"></i>
                        </span>

                    </button>

                    <div class="video-bottom-label">
                        <span data-en="WATCH OUR INTRODUCTION"
                              data-ar="شاهد الفيديو التعريفي"
                              data-zh="观看我们的介绍视频">
                            WATCH OUR INTRODUCTION
                        </span>
                        <i class="fas fa-arrow-up-right-from-square"></i>
                    </div>

                </div>

                <div class="video-decoration"></div>

                <div class="video-floating-card">

                    <div class="video-floating-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>

                    <div>
                        <h4 data-en="Learn. Connect. Grow."
                            data-ar="تعلّم. تواصل. تطوّر."
                            data-zh="学习 · 连接 · 成长">
                            Learn. Connect. Grow.
                        </h4>

                        <p data-en="Arabic language. Real connections."
                           data-ar="لغة عربية. تواصل حقيقي."
                           data-zh="阿拉伯语，真实的连接。">
                            Arabic language. Real connections.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>




<section class="testimonials-section" id="testimonials">
    <div class="container">

        <div class="testimonials-header">
            <div class="section-eyebrow">
                <span></span>
                <p data-en="LEARNERS' FEEDBACK"
   data-ar="آراء وتجارب المتعلمين"
   data-zh="学员反馈">
    LEARNERS' FEEDBACK
</p>
            </div>

            <h2 data-en="Every Arabic Learning Journey Matters"
                data-ar="كل رحلة لتعلم العربية تصنع فرقًا"
                data-zh="每一段阿拉伯语学习旅程都很重要">
                Every Arabic Learning Journey Matters
            </h2>

            <p class="testimonials-intro"
               data-en="Learning Arabic is more than studying a language. It is about building confidence, developing communication skills, and discovering a new culture. Explore learner experiences at EduMentra."
               data-ar="تعلم اللغة العربية أكثر من مجرد دراسة لغة؛ فهو رحلة لبناء الثقة وتطوير مهارات التواصل واكتشاف ثقافة جديدة. تعرف على تجارب التعلم مع إديو منترا."
               data-zh="学习阿拉伯语不仅仅是学习一门语言，更是建立自信、提升沟通能力和探索新文化的过程。了解学员在 EduMentra 的学习体验。">
                Learning Arabic is more than studying a language. It is about
                building confidence, developing communication skills, and
                discovering a new culture. Explore learner experiences at EduMentra.
            </p>
        </div>

        <div class="testimonials-wrapper">

            <div class="swiper testimonialsSwiper">
                <div class="swiper-wrapper">

                    @forelse ($customerReviews as $customerReview)
                     <div class="swiper-slide">
                        <div class="testimonial-card">

                            <div class="testimonial-top">
                                <div class="testimonial-quote">
                                    <i class="fas fa-quote-right"></i>
                                </div>

                                <div class="testimonial-stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>

                            <p class="testimonial-text">{{ $customerReview->comment }}</p>

                            <div class="testimonial-divider"></div>

                            <div class="testimonial-author">
                                <div class="author-avatar">
                                    <i class="fas fa-user"></i>
                                </div>

                                <div class="author-info">
                                    <h4>{{ $customerReview->name }}</h4>
                                    <span>{{ $customerReview->system_type }}</span>
                                </div>

                                <div class="author-location">
                                    <i class="fas fa-globe"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                    @empty
                        <div class="swiper-slide">
                            <div class="testimonial-card">
                                <p class="testimonial-text">لا توجد تقييمات منشورة حتى الآن.</p>
                            </div>
                        </div>
                    @endforelse

                </div>
            </div>

        </div>

        <div class="testimonials-footer">
            <span class="footer-line"></span>
            <p data-en="Your Arabic learning journey starts here."
               data-ar="رحلتك في تعلم اللغة العربية تبدأ من هنا."
               data-zh="您的阿拉伯语学习之旅从这里开始。">
                Your Arabic learning journey starts here.
            </p>
            <span class="footer-line"></span>
        </div>

    </div>
</section>

 <section class="final-cta-section" id="finalCTA">

     <div class="cta-bg-overlay"></div>
    <div class="cta-pattern"></div>

     <div class="cta-decoration cta-decoration-one"></div>
    <div class="cta-decoration cta-decoration-two"></div>

    <div class="container">

        <div class="final-cta-content">

             <div class="cta-eyebrow">
                <span></span>

                <p data-en="YOUR ARABIC JOURNEY STARTS HERE"
                      data-ar="رحلتك في تعلم العربية تبدأ هنا"
                      data-zh="你的阿拉伯语学习之旅从这里开始">
                    YOUR ARABIC JOURNEY STARTS HERE
                </p>

                <span></span>
            </div>

             <h2>
                <span class="cta-heading-main"
                      data-en="Ready to Start Your"
                      data-ar="هل أنت مستعد لبدء"
                      data-zh="准备好开启你的">
                    Ready to Start Your
                </span>

                <span class="cta-heading-highlight"
                      data-en="Arabic Journey?"
                      data-ar="رحلتك في تعلم العربية؟"
                      data-zh="阿拉伯语学习之旅了吗？">
                    Arabic Journey?
                </span>
            </h2>

             <p data-en="Whether you want to learn Arabic for everyday communication, academic growth, or cultural understanding, EduMentra is here to guide you every step of the way."
               data-ar="سواء كنت ترغب في تعلم العربية للتواصل اليومي أو التطور الأكاديمي أو فهم الثقافة العربية، فإن EduMentra هنا لمساعدتك في كل خطوة."
               data-zh="无论你是为了日常交流、学术发展还是了解阿拉伯文化而学习阿拉伯语，EduMentra 都将陪伴你走好每一步。">

                Whether you want to learn Arabic for everyday communication,
                academic growth, or cultural understanding, EduMentra is here
                to guide you every step of the way.

            </p>

             <div class="cta-buttons">

                <a href="#programs" class="cta-primary-btn">

                    <span data-en="Start Learning Today"
                          data-ar="ابدأ التعلم اليوم"
                          data-zh="立即开始学习">
                        Start Learning Today
                    </span>
                    <i class="fa-solid fa-arrow-right"></i>

                </a>

                <a href="contact.html" class="cta-secondary-btn">

                    <span data-en="Contact Us"
      data-ar="تواصل معنا"
      data-zh="联系我们">
    Contact Us
</span>

                </a>

            </div>

             <div class="cta-note">

                <i class="fa-solid fa-circle-check"></i>

                <span data-en="Personalised guidance • Flexible learning options"
                      data-ar="إرشاد تعليمي مخصص • خيارات تعلم مرنة"
                      data-zh="个性化指导 • 灵活的学习方式">
                    Personalised guidance • Flexible learning options
                </span>

            </div>

        </div>

    </div>

</section>

<section class="location-section" id="location">
    <div class="container">

        <div class="location-header">

            <div class="location-eyebrow">
                <span></span>
                <p data-en="VISIT OUR CENTRE IN CAIRO"
                   data-ar="زوروا مركزنا في القاهرة"
                   data-zh="欢迎访问我们位于开罗的中心">
                    VISIT OUR CENTRE IN CAIRO
                </p>
            </div>

            <h2 data-en="Find Your Arabic Learning Centre in <span>Cairo</span>"
                data-ar="اكتشف مركز تعلم العربية في <span>القاهرة</span>"
                data-zh="在<span>开罗</span>寻找您的阿拉伯语学习中心">
                Find Your Arabic Learning Centre in <span>Cairo</span>
            </h2>

            <p data-en="Looking for Arabic classes in Cairo? Visit EduMentra and explore on-site Arabic learning opportunities for non-native speakers in a welcoming educational environment."
               data-ar="هل تبحث عن دروس لتعلم اللغة العربية في القاهرة؟ قم بزيارة إديو منترا واستكشف فرص تعلم العربية حضوريًا لغير الناطقين بها في بيئة تعليمية ترحيبية."
               data-zh="正在寻找开罗的阿拉伯语课程吗？欢迎访问 EduMentra，在友好的教育环境中了解面向非阿拉伯语母语者的线下阿拉伯语学习机会。">
                Looking for Arabic classes in Cairo? Visit EduMentra and
                explore on-site Arabic learning opportunities for non-native
                speakers in a welcoming educational environment.
            </p>

        </div>

        <div class="location-wrapper">

            <div class="location-info">

                <div class="location-info-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>

                <span class="location-label"
                      data-en="OUR LOCATION"
                      data-ar="موقعنا"
                      data-zh="我们的位置">
                    OUR LOCATION
                </span>

                <h3 data-en="EduMentra <span>Learning Centre</span>"
                    data-ar="مركز <span>إديو منترا</span>"
                    data-zh="EduMentra <span>学习中心</span>">
                    EduMentra <span>Learning Centre</span>
                </h3>

                <p class="location-description"
                   data-en="Our Arabic language learning centre is located in Cairo, Egypt. Connect with our team to explore on-site learning options and find a suitable way to begin your Arabic learning journey."
                   data-ar="يقع مركز إديو منترا لتعليم اللغة العربية في القاهرة، مصر. تواصل مع فريقنا للتعرف على خيارات التعلم الحضوري واختيار الطريقة المناسبة لبدء رحلتك في تعلم العربية."
                   data-zh="我们的阿拉伯语学习中心位于埃及开罗。欢迎联系我们的团队，了解线下学习方式，并找到适合您的阿拉伯语学习起点。">
                    Our Arabic language learning centre is located in Cairo,
                    Egypt. Connect with our team to explore on-site learning
                    options and find a suitable way to begin your Arabic
                    learning journey.
                </p>

                <div class="location-detail">

                    <div class="detail-icon">
                        <i class="fas fa-location-dot"></i>
                    </div>

                    <div>
                        <span data-en="FULL ADDRESS"
                              data-ar="العنوان بالتفصيل"
                              data-zh="详细地址">
                            FULL ADDRESS
                        </span>

                        <p>{{ $siteSetting?->address ?? '16 Obour Buildings, Salah Salem Street, Floor 6, Cairo, Egypt' }}</p>
                    </div>

                </div>

                <div class="location-detail">

                    <div class="detail-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>

                    <div>
                        <span data-en="CALL OUR TEAM"
                              data-ar="اتصل بفريقنا"
                              data-zh="联系我们的团队">
                            CALL OUR TEAM
                        </span>

                        <a href="tel:+201130947464">
                            {{ $siteSetting?->phone ?? '+20 113 094 7464' }}
                        </a>
                    </div>

                </div>
                <div class="location-detail">

                    <div class="detail-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>

                    <div>
                        <span data-en="Contact Us via WhatsApp"
      data-ar="تواصل معنا عبر واتساب"
      data-zh="通过 WhatsApp 联系我们">
    Contact Us via WhatsApp
</span>

                        <a href="https://wa.me/{{ $siteSetting?->whatsapp ?? '201130947464' }}">
                            {{ $siteSetting?->whatsapp_number ?? '+20 113 094 7464' }}
                        </a>
                    </div>

                </div>

                <a href="https://maps.app.goo.gl/joDYSAUNe9DWseBk9?g_st=ac"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="location-button">

                    <span data-en="Get Directions"
                          data-ar="احصل على الاتجاهات"
                          data-zh="获取路线">
                        Get Directions
                    </span>

                    <i class="fas fa-arrow-up-right-from-square"></i>

                </a>

            </div>

            <div class="location-map-wrapper">

                <div class="location-map">

                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3452.6163358099675!2d31.308451199999997!3d30.076530099999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14583f4c5d7fa5f9%3A0x280c3f1b1eb4651e!2z2aHZpiDYudmF2KfZitixINin2YTYudio2YjYsQ!5e0!3m2!1sar!2seg!4v1796587431655!5m2!1sar!2seg"
                        title="EduMentra Arabic Learning Centre Location in Cairo, Egypt"
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen>
                    </iframe>

                </div>

                <div class="map-caption">

                    <div class="map-caption-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>

                    <div>
                        <strong>EduMentra</strong>

                        <span data-en="Cairo, Egypt"
                              data-ar="القاهرة، مصر"
                              data-zh="埃及开罗">
                            Cairo, Egypt
                        </span>
                    </div>

                    <i class="fas fa-location-arrow map-caption-arrow"></i>

                </div>

            </div>

        </div>

    </div>
</section>




    </main>



@include('frontend.partials.Footer')


     <div class="video-modal" id="videoModal" aria-hidden="true">

        <div class="video-modal-content">

            <button class="video-modal-close"
                    id="closeVideo"
                    type="button"
                    aria-label="Close video">
                <i class="fas fa-times"></i>
            </button>

            <video id="popupVideo" controls playsinline>
                <source src="{{ Vite::asset('resources/images/1.mp4') }}" type="video/mp4">
                Your browser does not support HTML5 video.
            </video>

        </div>

    </div>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  </body>
</html>
