<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Teacher Training & Professional Development | EduMentra</title>

<meta name="description"
      content="Explore teacher training and professional development at EduMentra. Develop teaching methodology, educational skills, digital learning practices, and EdTech integration.">

<meta name="keywords"
      content="teacher professional development, teacher training courses, teaching skills development, educational technology training, teacher development programmes, EdTech training, EduMentra">

<link rel="canonical"
      href="{{ url()->current() }}">

<meta property="og:type" content="website">
<meta property="og:title"
      content="Teacher Training & Professional Development | EduMentra">
<meta property="og:description"
      content="Strengthen your teaching skills, explore educational technology, and discover professional development opportunities with EduMentra.">
<meta property="og:url"
      content="{{ url()->current() }}">
<meta property="og:image"
      content="{{ Vite::asset('resources/images/logo.png') }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title"
      content="Teacher Development Programmes | EduMentra">
<meta name="twitter:description"
      content="Explore professional development and teacher training opportunities at EduMentra.">
<meta name="twitter:image"
      content="{{ Vite::asset('resources/images/logo.png') }}">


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

            <nav class="online-hero-breadcrumb" aria-label="Breadcrumb">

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
                      data-en="Teacher Development"
                      data-ar="التطوير المهني للمعلمين"
                      data-zh="教师专业发展">
                    Teacher Development
                </span>

            </nav>

            <div class="online-hero-eyebrow">
                <span></span>

                <p data-en="PROFESSIONAL DEVELOPMENT FOR TEACHERS"
                   data-ar="التطوير المهني للمعلمين"
                   data-zh="教师专业发展">
                    PROFESSIONAL DEVELOPMENT FOR TEACHERS
                </p>
            </div>

            <h1 id="onlineHeroTitle"
                data-en="Develop Your Teaching Skills.<span>Inspire Better Learning.</span>"
                data-ar="طوّر مهاراتك التدريسية.<span>وألهم تعلّمًا أفضل.</span>"
                data-zh="提升您的教学技能。<span>启发更优质的学习。</span>">
                Develop Your Teaching Skills.
                <span>Inspire Better Learning.</span>
            </h1>

            <p class="online-hero-description"
               data-en="Explore professional development and teacher training opportunities at EduMentra. Strengthen your teaching methodology, develop practical educational skills, and discover approaches to digital learning and educational technology that support more engaging learning experiences."
               data-ar="اكتشف فرص التطوير المهني والتدريب التربوي للمعلمين مع إديو منترا. عزز منهجياتك التدريسية، وطوّر مهاراتك التعليمية العملية، وتعرّف على أساليب التعلم الرقمي وتكنولوجيا التعليم التي تساعد على تقديم تجارب تعليمية أكثر تفاعلًا."
               data-zh="探索 EduMentra 提供的教师专业发展与培训机会。提升教学方法，发展实用教育技能，并了解数字化学习与教育技术，打造更具吸引力的学习体验。">
                Explore professional development and teacher training
                opportunities at EduMentra. Strengthen your teaching
                methodology, develop practical educational skills, and
                discover approaches to digital learning and educational
                technology that support more engaging learning experiences.
            </p>

            <div class="online-hero-actions">

                <a href="#teachersFeatures"
                   class="online-hero-primary-btn">

                    <span data-en="Explore Teacher Training"
                          data-ar="استكشف برامج تدريب المعلمين"
                          data-zh="探索教师培训项目">
                        Explore Teacher Training
                    </span>

                    <i class="fas fa-arrow-right"
                       aria-hidden="true"></i>

                </a>

                <a href="{{ route('frontend.contact') }}"
                   class="online-hero-secondary-btn">

                    <span data-en="Discuss Your Development Goals"
                          data-ar="ناقش أهدافك التطويرية"
                          data-zh="咨询您的专业发展目标">
                        Discuss Your Development Goals
                    </span>

                    <i class="fas fa-arrow-up-right-from-square"
                       aria-hidden="true"></i>

                </a>

            </div>

        </div>

        <div class="online-hero-bottom">

            <div class="online-hero-bottom-label">

                <span class="online-hero-bottom-dot"></span>

                <span data-en="TEACHER TRAINING & PROFESSIONAL GROWTH"
                      data-ar="تدريب المعلمين والنمو المهني"
                      data-zh="教师培训与专业成长">
                    TEACHER TRAINING & PROFESSIONAL GROWTH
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

    <div class="online-hero-side-text">
        EDUMENTRA · INSPIRE THE FUTURE
    </div>

</section>


<section class="online-features-section" id="teachersFeatures"
         aria-labelledby="teachersFeaturesTitle">

    <div class="container">

        <div class="online-features-header">

            <div class="online-section-label">
                <span></span>
                <p data-en="TEACHER PROFESSIONAL DEVELOPMENT"
                   data-ar="التطوير المهني للمعلمين"
                   data-zh="教师专业发展">
                    TEACHER PROFESSIONAL DEVELOPMENT
                </p>
            </div>

            <h2 id="teachersFeaturesTitle"
                data-en="Develop the Skills to Become a More Effective Educator."
                data-ar="طوّر مهاراتك لتصبح معلمًا أكثر فاعلية وتأثيرًا."
                data-zh="提升专业技能，成为更高效的教育者。">
                Develop the Skills to Become a More Effective Educator.
            </h2>

            <p data-en="Explore key areas of teacher training and professional development, from modern teaching methodology and classroom management to educational technology and continuous learning. Build practical skills that support more effective teaching and meaningful learner engagement."
               data-ar="اكتشف مجالات أساسية في تدريب المعلمين والتطوير المهني، بداية من منهجيات التدريس الحديثة وإدارة الفصل الدراسي وصولًا إلى تكنولوجيا التعليم والتعلم المستمر. طوّر مهارات عملية تدعم التدريس الفعال وتعزز مشاركة المتعلمين."
               data-zh="探索教师培训与专业发展的核心领域，从现代教学方法和课堂管理，到教育技术与持续学习。培养实用技能，提升教学效果并促进学习者积极参与。">
                Explore key areas of teacher training and professional
                development, from modern teaching methodology and classroom
                management to educational technology and continuous learning.
                Build practical skills that support more effective teaching
                and meaningful learner engagement.
            </p>

        </div>

        <div class="online-features-grid">

             <article class="online-feature-card online-feature-large">

                <img src="{{ Vite::asset('resources/images/onsite-1.jpg') }}"
                     alt="Modern teaching methodology and professional teacher training"
                     loading="lazy"
                     decoding="async">

                <div class="online-feature-overlay" aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">01</span>

                    <div>
                        <h3 data-en="Modern Teaching Methodology"
                            data-ar="منهجيات التدريس الحديثة"
                            data-zh="现代教学方法">
                            Modern Teaching Methodology
                        </h3>

                        <p data-en="Explore learner-centred teaching approaches, interactive techniques, and practical strategies for delivering engaging and effective lessons."
                           data-ar="اكتشف أساليب التدريس التي تركز على المتعلم، والتقنيات التفاعلية، والاستراتيجيات العملية لتقديم دروس فعالة وجذابة."
                           data-zh="探索以学习者为中心的教学方法、互动技巧，以及设计有吸引力且有效课程的实用策略。">
                            Explore learner-centred teaching approaches,
                            interactive techniques, and practical strategies
                            for delivering engaging and effective lessons.
                        </p>
                    </div>

                </div>

                <div class="online-feature-icon">
                    <i class="fas fa-chalkboard-teacher"
                       aria-hidden="true"></i>
                </div>

            </article>

             <article class="online-feature-card">

                <img src="{{ Vite::asset('resources/images/onsite-2.jpg') }}"
                     alt="Effective classroom management and positive learning environment"
                     loading="lazy"
                     decoding="async">

                <div class="online-feature-overlay" aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">02</span>

                    <div>
                        <h3 data-en="Classroom Management"
                            data-ar="إدارة الفصل الدراسي"
                            data-zh="课堂管理">
                            Classroom Management
                        </h3>

                        <p data-en="Develop practical strategies for managing classroom dynamics, encouraging positive behaviour, and creating supportive learning environments."
                           data-ar="طوّر استراتيجيات عملية لإدارة التفاعلات داخل الفصل، وتشجيع السلوك الإيجابي، وتهيئة بيئة تعليمية داعمة."
                           data-zh="培养管理课堂互动、鼓励积极行为和营造支持性学习环境的实用策略。">
                            Develop practical strategies for managing
                            classroom dynamics, encouraging positive behaviour,
                            and creating supportive learning environments.
                        </p>
                    </div>

                </div>

                <div class="online-feature-icon">
                    <i class="fas fa-users"
                       aria-hidden="true"></i>
                </div>

            </article>

             <article class="online-feature-card">

                <img src="{{ Vite::asset('resources/images/onsite-3.jpg') }}"
                     alt="Lesson planning and curriculum design for educators"
                     loading="lazy"
                     decoding="async">

                <div class="online-feature-overlay" aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">03</span>

                    <div>
                        <h3 data-en="Lesson Planning & Design"
                            data-ar="تخطيط الدروس وتصميمها"
                            data-zh="课程规划与设计">
                            Lesson Planning & Design
                        </h3>

                        <p data-en="Learn to plan structured lessons, define clear learning objectives, select suitable activities, and align teaching methods with learner needs."
                           data-ar="تعلم كيفية تخطيط دروس منظمة، وتحديد أهداف تعليمية واضحة، واختيار الأنشطة المناسبة، ومواءمة أساليب التدريس مع احتياجات المتعلمين."
                           data-zh="学习如何规划系统化课程、设定明确的学习目标、选择合适的活动，并根据学习者需求调整教学方法。">
                            Learn to plan structured lessons, define clear
                            learning objectives, select suitable activities,
                            and align teaching methods with learner needs.
                        </p>
                    </div>

                </div>

                <div class="online-feature-icon">
                    <i class="fas fa-book-open"
                       aria-hidden="true"></i>
                </div>

            </article>

             <article class="online-feature-card">

                <img src="{{ Vite::asset('resources/images/onsite-4.jpg') }}"
                     alt="Student engagement and interactive teaching activities"
                     loading="lazy"
                     decoding="async">

                <div class="online-feature-overlay" aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">04</span>

                    <div>
                        <h3 data-en="Student Engagement"
                            data-ar="تعزيز مشاركة المتعلمين"
                            data-zh="提升学生参与度">
                            Student Engagement
                        </h3>

                        <p data-en="Discover ways to encourage active participation, meaningful communication, collaboration, and learner motivation throughout the educational experience."
                           data-ar="اكتشف طرقًا لتشجيع المشاركة الفعالة والتواصل الهادف والتعاون وتحفيز المتعلمين خلال التجربة التعليمية."
                           data-zh="探索如何在学习过程中促进积极参与、有意义的交流、合作与学习动力。">
                            Discover ways to encourage active participation,
                            meaningful communication, collaboration, and
                            learner motivation throughout the educational experience.
                        </p>
                    </div>

                </div>

                <div class="online-feature-icon">
                    <i class="fas fa-handshake"
                       aria-hidden="true"></i>
                </div>

            </article>

             <article class="online-feature-card">

                <img src="{{ Vite::asset('resources/images/onsite-5.jpg') }}"
                     alt="Student assessment and constructive educational feedback"
                     loading="lazy"
                     decoding="async">

                <div class="online-feature-overlay" aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">05</span>

                    <div>
                        <h3 data-en="Assessment & Constructive Feedback"
                            data-ar="التقييم والتغذية الراجعة البنّاءة"
                            data-zh="评估与建设性反馈">
                            Assessment & Constructive Feedback
                        </h3>

                        <p data-en="Explore assessment techniques, monitor learner progress, and use constructive feedback to identify strengths and support continuous improvement."
                           data-ar="تعرّف على أساليب التقييم، وتابع تقدم المتعلمين، واستخدم التغذية الراجعة البنّاءة لتحديد نقاط القوة ودعم التحسين المستمر."
                           data-zh="了解评估技巧，跟踪学习者的进步，并运用建设性反馈发现优势、促进持续提升。">
                            Explore assessment techniques, monitor learner
                            progress, and use constructive feedback to identify
                            strengths and support continuous improvement.
                        </p>
                    </div>

                </div>

                <div class="online-feature-icon">
                    <i class="fas fa-chart-line"
                       aria-hidden="true"></i>
                </div>

            </article>

             <article class="online-feature-card online-feature-large">

                <img src="{{ Vite::asset('resources/images/onsite-6.jpg') }}"
                     alt="Educational technology and continuous professional development for teachers"
                     loading="lazy"
                     decoding="async">

                <div class="online-feature-overlay" aria-hidden="true"></div>

                <div class="online-feature-content">

                    <span class="online-feature-number">06</span>

                    <div>
                        <h3 data-en="Digital Teaching & Professional Growth"
                            data-ar="التدريس الرقمي والتطوير المهني"
                            data-zh="数字化教学与专业成长">
                            Digital Teaching & Professional Growth
                        </h3>

                        <p data-en="Explore digital teaching tools, educational technology integration, online teaching practices, and opportunities to keep developing your professional skills."
                           data-ar="اكتشف أدوات التدريس الرقمية، ودمج تكنولوجيا التعليم، وممارسات التدريس عبر الإنترنت، وفرص مواصلة تطوير مهاراتك المهنية."
                           data-zh="探索数字教学工具、教育技术整合、在线教学实践，以及持续提升专业技能的机会。">
                            Explore digital teaching tools, educational
                            technology integration, online teaching practices,
                            and opportunities to keep developing your
                            professional skills.
                        </p>
                    </div>

                </div>

                <div class="online-feature-icon">
                    <i class="fas fa-laptop-file"
                       aria-hidden="true"></i>
                </div>

            </article>

        </div>

    </div>

</section>

<section class="teachers-action-section" id="teachersLearning"
         aria-labelledby="teachersLearningTitle">

    <div class="container">

        <div class="teachers-action-wrapper">




            <div class="teachers-action-content">

                <div class="teachers-action-eyebrow">
                    <span></span>

                    <p data-en="FROM KNOWLEDGE TO PRACTICE"
                       data-ar="من المعرفة إلى التطبيق"
                       data-zh="从知识走向实践">
                        FROM KNOWLEDGE TO PRACTICE
                    </p>
                </div>

                <h2 id="teachersLearningTitle"
                    data-en="Transform Teaching Skills Into Meaningful Learning Experiences."
                    data-ar="حوّل مهاراتك التدريسية إلى تجارب تعليمية هادفة."
                    data-zh="将教学技能转化为有意义的学习体验。">
                    Transform Teaching Skills Into Meaningful Learning Experiences.
                </h2>

                <p class="teachers-action-description"
                   data-en="Effective teaching is more than delivering information. It involves planning purposeful lessons, choosing suitable teaching strategies, understanding learner needs, and creating an environment where students can participate and progress. Explore practical approaches that connect educational knowledge with everyday classroom practice."
                   data-ar="التدريس الفعّال يتجاوز مجرد تقديم المعلومات؛ فهو يشمل التخطيط لدروس هادفة، واختيار استراتيجيات تدريس مناسبة، وفهم احتياجات المتعلمين، وتهيئة بيئة تشجع الطلاب على المشاركة والتقدم. اكتشف أساليب عملية تربط المعرفة التربوية بالممارسة اليومية داخل الفصل."
                   data-zh="有效的教学不仅仅是传递信息，还包括规划有目标的课程、选择合适的教学策略、理解学习者的需求，并营造鼓励学生参与和进步的环境。探索将教育知识与日常课堂实践相结合的实用方法。">
                    Effective teaching is more than delivering information.
                    It involves planning purposeful lessons, choosing suitable
                    teaching strategies, understanding learner needs, and
                    creating an environment where students can participate
                    and progress. Explore practical approaches that connect
                    educational knowledge with everyday classroom practice.
                </p>

                <div class="teachers-action-list">

                     <div class="teachers-action-item">

                        <div class="teachers-action-number">01</div>

                        <div class="teachers-action-item-content">

                            <h4 data-en="Apply Effective Teaching Strategies"
                                data-ar="طبّق استراتيجيات تدريس فعّالة"
                                data-zh="应用有效的教学策略">
                                Apply Effective Teaching Strategies
                            </h4>

                            <p data-en="Explore learner-centred techniques that support clear instruction, active participation, and meaningful learning."
                               data-ar="اكتشف أساليب تركز على المتعلم وتدعم الشرح الواضح والمشاركة الفعالة والتعلم الهادف."
                               data-zh="探索以学习者为中心的方法，促进清晰教学、积极参与和有意义的学习。">
                                Explore learner-centred techniques that support
                                clear instruction, active participation, and
                                meaningful learning.
                            </p>

                        </div>

                        <i class="fas fa-arrow-up-right-from-square"
                           aria-hidden="true"></i>

                    </div>

                     <div class="teachers-action-item">

                        <div class="teachers-action-number">02</div>

                        <div class="teachers-action-item-content">

                            <h4 data-en="Plan Engaging Lessons"
                                data-ar="خطط لدروس تفاعلية"
                                data-zh="规划引人入胜的课程">
                                Plan Engaging Lessons
                            </h4>

                            <p data-en="Organise lesson objectives, activities, and learning resources to create structured and engaging educational experiences."
                               data-ar="نظّم أهداف الدروس وأنشطتها ومواردها التعليمية لتصميم تجارب تعليمية منظمة وتفاعلية."
                               data-zh="组织课程目标、活动和学习资源，打造有条理且富有吸引力的学习体验。">
                                Organise lesson objectives, activities, and
                                learning resources to create structured and
                                engaging educational experiences.
                            </p>

                        </div>

                        <i class="fas fa-arrow-up-right-from-square"
                           aria-hidden="true"></i>

                    </div>

                     <div class="teachers-action-item">

                        <div class="teachers-action-number">03</div>

                        <div class="teachers-action-item-content">

                            <h4 data-en="Respond to Diverse Learning Needs"
                                data-ar="راعِ احتياجات التعلم المختلفة"
                                data-zh="关注多样化的学习需求">
                                Respond to Diverse Learning Needs
                            </h4>

                            <p data-en="Explore inclusive teaching approaches that recognise different abilities, learning preferences, and student needs."
                               data-ar="اكتشف أساليب تدريس شاملة تراعي اختلاف القدرات وتفضيلات التعلم واحتياجات الطلاب."
                               data-zh="探索包容性的教学方法，关注不同能力、学习偏好和学生需求。">
                                Explore inclusive teaching approaches that
                                recognise different abilities, learning
                                preferences, and student needs.
                            </p>

                        </div>

                        <i class="fas fa-arrow-up-right-from-square"
                           aria-hidden="true"></i>

                    </div>

                </div>

                <a href="{{ route('frontend.courses') }}" class="teachers-action-btn">

                    <span data-en="Explore Teacher Development"
                          data-ar="استكشف برامج التطوير المهني"
                          data-zh="探索教师专业发展项目">
                        Explore Teacher Development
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
