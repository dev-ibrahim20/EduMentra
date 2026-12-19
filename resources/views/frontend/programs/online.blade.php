<!DOCTYPE html>
<html lang="en">
<head>

<!-- Basic SEO -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Learn Arabic Online | Online Arabic Courses | EduMentra</title>

<meta name="description"
      content="Learn Arabic online with EduMentra. Explore interactive online Arabic courses for non-native speakers and develop your speaking, listening, reading and writing skills.">

<meta name="author" content="EduMentra Learning Centre">

<meta name="robots"
      content="index, follow, max-image-preview:large">

<meta name="googlebot"
      content="index, follow">

<meta name="theme-color" content="#06372F">

<!-- Canonical URL -->
<link rel="canonical"
      href="{{ url()->current() }}">


<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">

<meta property="og:site_name"
      content="EduMentra Learning Centre">

<meta property="og:title"
      content="Learn Arabic Online | Online Arabic Courses | EduMentra">

<meta property="og:description"
      content="Discover online Arabic classes with EduMentra. Learn Arabic through interactive lessons, guided instruction and flexible learning programmes designed for non-native speakers.">

<meta property="og:url"
      content="{{ url()->current() }}">

<meta property="og:image"
      content="{{ Vite::asset('resources/images/logo.png') }}">

<meta property="og:image:alt"
      content="Online Arabic language learning with EduMentra">

<meta property="og:locale" content="en_US">


<!-- Twitter / X -->
<meta name="twitter:card"
      content="summary_large_image">

<meta name="twitter:title"
      content="Learn Arabic Online | EduMentra">

<meta name="twitter:description"
      content="Explore interactive online Arabic courses for non-native speakers with EduMentra. Learn Arabic from wherever you are.">

<meta name="twitter:image"
      content="{{ Vite::asset('resources/images/logo.png') }}">

<meta name="twitter:image:alt"
      content="EduMentra online Arabic learning programmes">


<!-- Favicon -->
<link rel="icon"
      type="image/png"
      href="{{ Vite::asset('resources/images/logo.png') }}">

<link rel="apple-touch-icon"
      href="{{ Vite::asset('resources/images/logo.png') }}">


<!-- Structured Data: Online Learning Web Page -->
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
  "@type": "WebPage",
  "name": "Learn Arabic Online with EduMentra",
  "url": "{{ url()->current() }}",
  "description": "Explore online Arabic language courses for non-native speakers with EduMentra Learning Centre.",
  "isPartOf": {
    "@type": "WebSite",
    "name": "EduMentra Learning Centre",
    "url": "{{ url('/') }}"
  },
  "about": {
    "@type": "EducationalOrganization",
    "name": "EduMentra Learning Centre",
    "url": "{{ url('/') }}",
    "email": "info@edumentra.com",
    "telephone": "+201130947464",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "16 Obour Buildings, Floor 6, Salah Salem Street",
      "addressLocality": "Cairo",
      "addressCountry": "EG"
    },
    "knowsAbout": [
      "Arabic Language Education",
      "Online Arabic Courses",
      "Modern Standard Arabic",
      "Egyptian Colloquial Arabic",
      "Arabic Language Learning for Non-Native Speakers"
    ]
  }
}
</script>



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


<section class="online-hero" id="onlineHero"
         aria-labelledby="onlineHeroTitle">

    <div class="online-hero-bg" aria-hidden="true"></div>
    <div class="online-hero-overlay" aria-hidden="true"></div>
    <div class="online-hero-pattern" aria-hidden="true"></div>

    <div class="container">

        <div class="online-hero-content">

            <nav class="online-hero-breadcrumb"
                 aria-label="Breadcrumb">

                <a href="{{ route('home') }}"
                   data-en="Home"
                   data-ar="الرئيسية"
                   data-zh="首页">
                    Home
                </a>

                <i class="fas fa-chevron-right" aria-hidden="true"></i>

                <a href="{{ route('home') }}#programs"
                   data-en="Programs"
                   data-ar="البرامج"
                   data-zh="课程项目">
                    Programs
                </a>

                <i class="fas fa-chevron-right" aria-hidden="true"></i>

                <span aria-current="page"
                      data-en="Online Arabic Learning"
                      data-ar="تعلم اللغة العربية عبر الإنترنت"
                      data-zh="在线阿拉伯语学习">
                    Online Arabic Learning
                </span>

            </nav>


            <div class="onsite-hero-eyebrow">
                <span aria-hidden="true"></span>

                <p data-en="FLEXIBLE ARABIC LEARNING, WHEREVER YOU ARE"
                   data-ar="تعلم العربية بمرونة أينما كنت"
                   data-zh="随时随地，灵活学习阿拉伯语">
                    FLEXIBLE ARABIC LEARNING, WHEREVER YOU ARE
                </p>
            </div>


            <h1 id="onlineHeroTitle"
                data-en="Learn Arabic Online.<br><span>Wherever You Are.</span>"
                data-ar="تعلّم العربية عبر الإنترنت.<br><span>أينما كنت.</span>"
                data-zh="在线学习阿拉伯语。<br><span>无论您身在何处。</span>">

                Learn Arabic Online.
                <span>Wherever You Are.</span>

            </h1>


            <p class="online-hero-description"
               data-en="Discover online Arabic classes with EduMentra, designed for non-native Arabic speakers at different learning levels. Develop your speaking, listening, reading, and writing skills through interactive online lessons and a flexible learning experience shaped around your goals."
               data-ar="اكتشف دورات اللغة العربية عبر الإنترنت مع إديو منترا، المصممة لغير الناطقين بالعربية بمختلف مستوياتهم. طوّر مهارات التحدث والاستماع والقراءة والكتابة من خلال دروس تفاعلية وتجربة تعليمية مرنة تتناسب مع أهدافك."
               data-zh="加入 EduMentra 在线阿拉伯语课程，课程面向不同水平的非阿拉伯语母语学习者。通过互动在线课程和灵活的学习体验，提升您的口语、听力、阅读和写作能力，实现个人学习目标。">

                Discover online Arabic classes with EduMentra, designed for non-native Arabic speakers at different learning levels. Develop your speaking, listening, reading, and writing skills through interactive online lessons and a flexible learning experience shaped around your goals.

            </p>


            <div class="online-hero-actions">

                <a href="{{ route('frontend.courses') }}"
                   class="online-hero-primary-btn">

                    <span data-en="Explore Online Arabic Courses"
                          data-ar="استكشف دورات اللغة العربية أونلاين"
                          data-zh="探索在线阿拉伯语课程">
                        Explore Online Arabic Courses
                    </span>

                    <i class="fas fa-arrow-right"
                       aria-hidden="true"></i>

                </a>


                <a href="{{ route('frontend.contact') }}"
                   class="online-hero-secondary-btn">

                    <span data-en="Talk to Our Team"
                          data-ar="تواصل مع فريقنا"
                          data-zh="联系我们的团队">
                        Talk to Our Team
                    </span>

                    <i class="fas fa-arrow-up-right-from-square"
                       aria-hidden="true"></i>

                </a>

            </div>

        </div>


        <div class="online-hero-bottom">

            <div class="online-hero-bottom-label">

                <span class="online-hero-bottom-dot"
                      aria-hidden="true"></span>

                <span data-en="INTERACTIVE ONLINE ARABIC LESSONS"
                      data-ar="دروس تفاعلية لتعلم اللغة العربية عبر الإنترنت"
                      data-zh="互动式在线阿拉伯语课程">
                    INTERACTIVE ONLINE ARABIC LESSONS
                </span>

            </div>


            <div class="online-hero-scroll">

                <span data-en="SCROLL TO EXPLORE"
                      data-ar="اكتشف المزيد"
                      data-zh="向下探索">
                    SCROLL TO EXPLORE
                </span>

                <i class="fas fa-arrow-down"
                   aria-hidden="true"></i>

            </div>

        </div>

    </div>


    <div class="online-hero-side-text"
         aria-hidden="true">
        EDUMENTRA · LEARN FROM ANYWHERE
    </div>

</section>

<section class="onsite-features-section" id="onlineFeatures"
         aria-labelledby="onlineFeaturesTitle">

    <div class="container">

        <div class="onsite-features-heading">

            <div class="onsite-features-eyebrow">
                <span aria-hidden="true"></span>

                <p data-en="THE ONLINE LEARNING ADVANTAGE"
                   data-ar="مميزات التعلم عبر الإنترنت"
                   data-zh="在线学习的优势">
                    THE ONLINE LEARNING ADVANTAGE
                </p>
            </div>

            <h2 id="onlineFeaturesTitle"
                data-en="More Flexibility. More Interaction. A Better Way to Learn Arabic."
                data-ar="مرونة أكبر. تفاعل أكثر. طريقة أفضل لتعلم العربية."
                data-zh="更灵活、更互动，让阿拉伯语学习更有效。">

                More Flexibility. More Interaction. A Better Way to Learn Arabic.

            </h2>

            <p data-en="Explore the benefits of learning Arabic online with EduMentra. From interactive lessons to personalised guidance, every part of the experience is designed to support your learning goals and fit into your daily routine."
               data-ar="اكتشف مميزات تعلم اللغة العربية عبر الإنترنت مع إديو منترا. من الدروس التفاعلية إلى التوجيه الفردي، صُممت التجربة التعليمية لدعم أهدافك ومساعدتك على دمج التعلم في روتينك اليومي."
               data-zh="探索与 EduMentra 在线学习阿拉伯语的优势。从互动课程到个性化指导，每个学习环节都旨在帮助您实现学习目标，并融入日常生活。">

                Explore the benefits of learning Arabic online with EduMentra. From interactive lessons to personalised guidance, every part of the experience is designed to support your learning goals and fit into your daily routine.

            </p>

        </div>


        <div class="onsite-features-grid">

            <article class="online-feature-card online-feature-large">

                <img src="{{ Vite::asset('resources/images/onsite-6.jpg') }}"
                     alt="Student accessing an online Arabic learning session from home"
                     loading="lazy"
                     decoding="async"
                     width="800"
                     height="600">

                <div class="online-feature-overlay"
                     aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">01</span>

                    <div>
                        <h3 data-en="Learn From Anywhere"
                            data-ar="تعلم من أي مكان"
                            data-zh="随时随地学习">
                            Learn From Anywhere
                        </h3>

                        <p data-en="Access your Arabic lessons from home or wherever you are. Online learning gives you the freedom to study without travelling to a physical classroom."
                           data-ar="احضر دروس اللغة العربية من منزلك أو من أي مكان تتواجد فيه. يمنحك التعلم عبر الإنترنت حرية الدراسة دون الحاجة إلى الذهاب إلى مقر تعليمي."
                           data-zh="无论您在家还是身处其他地方，都可以参加阿拉伯语课程。在线学习让您无需前往实体教室，也能灵活安排学习。">

                            Access your Arabic lessons from home or wherever you are. Online learning gives you the freedom to study without travelling to a physical classroom.

                        </p>
                    </div>

                </div>

                <div class="online-feature-icon" aria-hidden="true">
                    <i class="fas fa-globe"></i>
                </div>

            </article>


             <article class="online-feature-card">

                <img src="{{ Vite::asset('resources/images/onsite-5.jpg') }}"
                     alt="Interactive online Arabic lesson with a teacher and learner"
                     loading="lazy"
                     decoding="async"
                     width="600"
                     height="450">

                <div class="online-feature-overlay"
                     aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">02</span>

                    <div>
                        <h3 data-en="Interactive Online Lessons"
                            data-ar="دروس تفاعلية عبر الإنترنت"
                            data-zh="互动式在线课程">
                            Interactive Online Lessons
                        </h3>

                        <p data-en="Take an active role in your lessons. Ask questions, exchange ideas, and practise Arabic through guided activities and real-time interaction."
                           data-ar="شارك بفاعلية في دروسك، واطرح الأسئلة وتبادل الأفكار ومارس اللغة العربية من خلال أنشطة موجهة وتفاعل مباشر."
                           data-zh="积极参与课程，提出问题、交流想法，并通过教师指导的活动和实时互动练习阿拉伯语。">

                            Take an active role in your lessons. Ask questions, exchange ideas, and practise Arabic through guided activities and real-time interaction.

                        </p>
                    </div>

                </div>

                <div class="online-feature-icon" aria-hidden="true">
                    <i class="fas fa-video"></i>
                </div>

            </article>


             <article class="online-feature-card">

                <img src="{{ Vite::asset('resources/images/onsite-4.jpg') }}"
                     alt="Personalised Arabic learning plan and online study materials"
                     loading="lazy"
                     decoding="async"
                     width="600"
                     height="450">

                <div class="online-feature-overlay"
                     aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">03</span>

                    <div>
                        <h3 data-en="Learning Around Your Goals"
                            data-ar="تعلم يتناسب مع أهدافك"
                            data-zh="围绕您的目标开展学习">
                            Learning Around Your Goals
                        </h3>

                        <p data-en="Focus on what matters to you with learning activities suited to your current Arabic level, personal interests, and reasons for learning the language."
                           data-ar="ركز على ما يهمك من خلال أنشطة تعليمية تراعي مستواك الحالي في اللغة العربية واهتماماتك الشخصية وأسباب رغبتك في تعلمها."
                           data-zh="根据您当前的阿拉伯语水平、个人兴趣和学习目的，选择适合自己的学习活动。">

                            Focus on what matters to you with learning activities suited to your current Arabic level, personal interests, and reasons for learning the language.

                        </p>
                    </div>

                </div>

                <div class="online-feature-icon" aria-hidden="true">
                    <i class="fas fa-user-graduate"></i>
                </div>

            </article>


             <article class="online-feature-card">

                <img src="{{ Vite::asset('resources/images/onsite-3.jpg') }}"
                     alt="Arabic language educator providing guidance during an online lesson"
                     loading="lazy"
                     decoding="async"
                     width="600"
                     height="450">

                <div class="online-feature-overlay"
                     aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">04</span>

                    <div>
                        <h3 data-en="Guidance From Educators"
                            data-ar="توجيه ومتابعة من المعلمين"
                            data-zh="教师指导与学习反馈">
                            Guidance From Educators
                        </h3>

                        <p data-en="Receive explanations, learning guidance, and feedback to help you understand new concepts, identify areas for improvement, and develop your Arabic skills."
                           data-ar="احصل على الشرح والتوجيه والملاحظات التعليمية التي تساعدك على فهم المفاهيم الجديدة وتحديد الجوانب التي تحتاج إلى تطويرها وتحسين مهاراتك في اللغة العربية."
                           data-zh="通过讲解、学习指导和反馈，帮助您理解新知识、发现需要提升的方面，并逐步发展阿拉伯语能力。">

                            Receive explanations, learning guidance, and feedback to help you understand new concepts, identify areas for improvement, and develop your Arabic skills.

                        </p>
                    </div>

                </div>

                <div class="online-feature-icon" aria-hidden="true">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>

            </article>


             <article class="online-feature-card">

                <img src="{{ Vite::asset('resources/images/onsite-2.jpg') }}"
                     alt="Arabic language study materials for practical communication practice"
                     loading="lazy"
                     decoding="async"
                     width="600"
                     height="450">

                <div class="online-feature-overlay"
                     aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">05</span>

                    <div>
                        <h3 data-en="Arabic for Real-Life Communication"
                            data-ar="العربية للتواصل في الحياة اليومية"
                            data-zh="面向真实生活交流的阿拉伯语">
                            Arabic for Real-Life Communication
                        </h3>

                        <p data-en="Build practical language skills through vocabulary, conversations, and learning activities connected to everyday communication and real-life situations."
                           data-ar="طوّر مهاراتك اللغوية العملية من خلال المفردات والمحادثات والأنشطة التعليمية المرتبطة بالتواصل اليومي ومواقف الحياة الواقعية."
                           data-zh="通过词汇、对话以及贴近日常交流和真实生活场景的学习活动，培养实用的阿拉伯语能力。">

                            Build practical language skills through vocabulary, conversations, and learning activities connected to everyday communication and real-life situations.

                        </p>
                    </div>

                </div>

                <div class="online-feature-icon" aria-hidden="true">
                    <i class="fas fa-comments"></i>
                </div>

            </article>


             <article class="online-feature-card online-feature-large">

                <img src="{{ Vite::asset('resources/images/onsite-1.jpg') }}"
                     alt="Online Arabic learning connecting learners from different countries and backgrounds"
                     loading="lazy"
                     decoding="async"
                     width="800"
                     height="600">

                <div class="online-feature-overlay"
                     aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">06</span>

                    <div>
                        <h3 data-en="Connect Across Cultures"
                            data-ar="تواصل عبر الثقافات"
                            data-zh="跨越文化建立联系">
                            Connect Across Cultures
                        </h3>

                        <p data-en="Explore Arabic language and culture while connecting with a learning environment that welcomes people from different countries, experiences, and backgrounds."
                           data-ar="اكتشف اللغة والثقافة العربية من خلال بيئة تعليمية ترحب بالمتعلمين من مختلف البلدان والتجارب والخلفيات الثقافية."
                           data-zh="在欢迎不同国家、经历和文化背景学习者的环境中，探索阿拉伯语及其文化。">

                            Explore Arabic language and culture while connecting with a learning environment that welcomes people from different countries, experiences, and backgrounds.

                        </p>
                    </div>

                </div>

                <div class="online-feature-icon" aria-hidden="true">
                    <i class="fas fa-users"></i>
                </div>

            </article>

        </div>

    </div>

</section>


<section class="onsite-lesson-section" id="onlineLearning"
         aria-labelledby="onlineLearningTitle">

    <div class="container">

        <div class="onsite-lesson-layout">



            <div class="onsite-lesson-content">

                <div class="onsite-lesson-eyebrow">
                    <span aria-hidden="true"></span>

                    <p data-en="HOW ONLINE LEARNING WORKS"
                       data-ar="كيف تتم تجربة التعلم أونلاين"
                       data-zh="在线学习如何进行">
                        HOW ONLINE LEARNING WORKS
                    </p>
                </div>

                <h2 id="onlineLearningTitle"
                    data-en="More Than Online Lessons. A Learning Experience Built Around You."
                    data-ar="أكثر من مجرد دروس أونلاين. تجربة تعليمية تتمحور حولك."
                    data-zh="不只是在线课程，更是以您为中心的学习体验。">

                    More Than Online Lessons. A Learning Experience Built Around You.

                </h2>

                <p class="online-learning-description"
                   data-en="At EduMentra, online Arabic learning is designed to keep you actively involved throughout each lesson. Through guided explanations, meaningful interaction, and practical language activities, you can develop your Arabic skills and apply what you learn with greater confidence."
                   data-ar="في إديو منترا، صُممت تجربة تعلم اللغة العربية عبر الإنترنت لتجعلك مشاركًا بفاعلية في كل درس. فمن خلال الشرح الموجه والتفاعل الهادف والأنشطة اللغوية العملية، يمكنك تطوير مهاراتك في اللغة العربية واستخدام ما تتعلمه بثقة أكبر."
                   data-zh="在 EduMentra，在线阿拉伯语学习注重让您积极参与每一堂课。通过教师讲解、有效互动和实用语言活动，您可以逐步提升阿拉伯语能力，并更加自信地运用所学知识。">

                    At EduMentra, online Arabic learning is designed to keep you actively involved throughout each lesson. Through guided explanations, meaningful interaction, and practical language activities, you can develop your Arabic skills and apply what you learn with greater confidence.

                </p>


                <div class="onsite-lesson-steps">

                     <div class="onsite-lesson-step">

                        <div class="onsite-step-number"
                             aria-hidden="true">
                            01
                        </div>

                        <div class="onsite-step-content">
                            <h3 data-en="Practise Speaking and Communication"
                                data-ar="طوّر مهارات التحدث والتواصل"
                                data-zh="练习口语与交流">
                                Practise Speaking and Communication
                            </h3>

                            <p data-en="Take part in conversations, practise pronunciation, and build your ability to express ideas in Arabic."
                               data-ar="شارك في المحادثات، وتدرب على النطق، وطوّر قدرتك على التعبير عن أفكارك باللغة العربية."
                               data-zh="参与对话、练习发音，并提升用阿拉伯语表达想法的能力。">

                                Take part in conversations, practise pronunciation, and build your ability to express ideas in Arabic.

                            </p>
                        </div>

                    </div>


                    <div class="onsite-lesson-step">

                        <div class="onsite-step-number"
                             aria-hidden="true">
                            02
                        </div>

                        <div class="onsite-step-content">
                            <h3 data-en="Understand and Apply New Concepts"
                                data-ar="افهم المفاهيم الجديدة وطبّقها"
                                data-zh="理解并运用新知识">
                                Understand and Apply New Concepts
                            </h3>

                            <p data-en="Explore vocabulary, grammar, and language structures through clear explanations and guided learning activities."
                               data-ar="تعرّف على المفردات والقواعد والتراكيب اللغوية من خلال الشرح الواضح والأنشطة التعليمية الموجهة."
                               data-zh="通过清晰的讲解和指导性学习活动，学习词汇、语法和语言结构。">

                                Explore vocabulary, grammar, and language structures through clear explanations and guided learning activities.

                            </p>
                        </div>

                    </div>


                    <div class="onsite-lesson-step">

                        <div class="onsite-step-number"
                             aria-hidden="true">
                            03
                        </div>

                        <div class="onsite-step-content">
                            <h3 data-en="Make Progress Towards Your Goals"
                                data-ar="تقدم نحو تحقيق أهدافك"
                                data-zh="朝着学习目标稳步前进">
                                Make Progress Towards Your Goals
                            </h3>

                            <p data-en="Develop your skills through learning activities that reflect your current level, interests, and reasons for studying Arabic."
                               data-ar="طوّر مهاراتك من خلال أنشطة تعليمية تراعي مستواك الحالي واهتماماتك وأسباب رغبتك في دراسة اللغة العربية."
                               data-zh="通过符合您当前水平、兴趣和阿拉伯语学习目的的活动，逐步提升语言能力。">

                                Develop your skills through learning activities that reflect your current level, interests, and reasons for studying Arabic.

                            </p>
                        </div>

                    </div>

                </div>


                <a href="{{ route('frontend.courses') }}"
                    class="onsite-lesson-btn"
                   aria-label="Explore EduMentra online Arabic courses">

                    <span data-en="Explore Online Arabic Courses"
                          data-ar="استكشف دورات اللغة العربية أونلاين"
                          data-zh="探索在线阿拉伯语课程">
                        Explore Online Arabic Courses
                    </span>

                    <i class="fas fa-arrow-right"
                       aria-hidden="true"></i>

                </a>

            </div>
 <div class="onsite-lesson-visual">

                <div class="onsite-lesson-image-main">

                    <img src="{{ Vite::asset('resources/images/program-1.jpg') }}"
                         alt="In-person Arabic language learning at EduMentra in Cairo"
                         loading="lazy"
                         decoding="async"
                         width="700"
                         height="850">

                </div>

                <div class="onsite-lesson-image-accent">

                    <img src="{{ Vite::asset('resources/images/onsite-7.jpg') }}"
                         alt="Arabic language textbooks and learning materials used for classroom study"
                         loading="lazy"
                         decoding="async"
                         width="450"
                         height="550">

                </div>

                 <div class="onsite-lesson-floating-card">

                    <div class="onsite-floating-icon">
                        <i class="fas fa-comments"
                           aria-hidden="true"></i>
                    </div>

                    <div>

                        <strong data-en="Learn by Doing"
                                data-ar="تعلّم بالممارسة"
                                data-zh="在实践中学习">
                            Learn by Doing
                        </strong>

                        <span data-en="Learn. Practise. Progress."
                              data-ar="تعلّم. مارس. تقدّم."
                              data-zh="学习 · 练习 · 进步">
                            Learn. Practise. Progress.
                        </span>

                    </div>

                </div>

                <div class="onsite-lesson-decoration"
                     aria-hidden="true"></div>

            </div>
        </div>

    </div>

</section>





<section class="courses-cta-section unified-cta"
         aria-labelledby="unifiedCtaTitle">

    <div class="container">

        <div class="courses-cta-wrapper">

            <div class="courses-cta-content">

                <span class="courses-cta-eyebrow"
                      data-en="LEARN · CONNECT · GROW"
                      data-ar="تعلّم · تواصل · تطوّر"
                      data-zh="学习 · 连接 · 成长">
                    LEARN · CONNECT · GROW
                </span>

                <h2 id="unifiedCtaTitle"
                    data-en="Discover New Opportunities to Learn, Grow, and Develop with EduMentra."
                    data-ar="اكتشف آفاقًا جديدة للتعلم والنمو والتطور مع إديو منترا."
                    data-zh="与 EduMentra 一起探索学习、成长与发展的新机遇。">
                    Discover New Opportunities to Learn, Grow, and Develop with EduMentra.
                </h2>

                <p data-en="Whether you are looking to learn Arabic through face-to-face classes in Cairo, enjoy the flexibility of online learning, or strengthen your professional teaching skills, EduMentra offers learning and development opportunities designed to support your journey and help you achieve your goals."
                   data-ar="سواء كنت ترغب في تعلم اللغة العربية من خلال الدروس الحضورية في القاهرة، أو الاستفادة من مرونة التعلم عبر الإنترنت، أو تطوير مهاراتك المهنية في التدريس، تقدم لك إديو منترا فرصًا تعليمية وتطويرية تدعم رحلتك وتساعدك على تحقيق أهدافك."
                   data-zh="无论您希望通过在开罗的面对面课程学习阿拉伯语、享受在线学习的灵活性，还是提升专业教学技能，EduMentra 都提供支持您成长并帮助您实现目标的学习与发展机会。">
                    Whether you are looking to learn Arabic through face-to-face classes in Cairo, enjoy the flexibility of online learning, or strengthen your professional teaching skills, EduMentra offers learning and development opportunities designed to support your journey and help you achieve your goals.
                </p>

                <a href="{{ route('frontend.contact') }}"
                   class="courses-cta-button"
                   aria-label="Contact EduMentra to explore learning opportunities">

                    <span data-en="Explore Your Opportunities"
                          data-ar="اكتشف فرصك التعليمية"
                          data-zh="探索您的学习机会">
                        Explore Your Opportunities
                    </span>

                    <i class="fas fa-arrow-right" aria-hidden="true"></i>

                </a>

            </div>

            <div class="courses-cta-decoration unified-cta-decoration"
                 aria-hidden="true">

                <div class="cta-circle cta-circle-one"></div>
                <div class="cta-circle cta-circle-two"></div>

                <div class="unified-cta-icons">

                    <div class="unified-cta-icon">
                        <i class="fas fa-school"></i>
                    </div>

                    <div class="unified-cta-icon">
                        <i class="fas fa-laptop"></i>
                    </div>

                    <div class="unified-cta-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>

                </div>

                <span class="cta-decoration-text">
                    LEARN · CONNECT · GROW
                </span>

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
