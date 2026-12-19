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
        <section class="onsite-features-section" id="onsiteFeatures"
         aria-labelledby="onsiteFeaturesTitle">

    <div class="container">

        <!-- Section Heading -->
        <div class="onsite-features-heading">

            <div class="onsite-features-eyebrow">
                <span aria-hidden="true"></span>

                <p data-en="THE EDUMENTRA LEARNING EXPERIENCE"
                   data-ar="تجربة التعلم في إديو منترا"
                   data-zh="EDUMENTRA 学习体验">
                    THE EDUMENTRA LEARNING EXPERIENCE
                </p>

                <span aria-hidden="true"></span>
            </div>

            <h2 id="onsiteFeaturesTitle"
                data-en="A Practical Way to Learn Arabic.<br><span>More Than Classroom Lessons.</span>"
                data-ar="طريقة عملية لتعلم اللغة العربية.<br><span>أكثر من مجرد دروس داخل الفصل.</span>"
                data-zh="以实践的方式学习阿拉伯语。<br><span>不止于课堂学习。</span>">

                A Practical Way to Learn Arabic.
                <span>More Than Classroom Lessons.</span>

            </h2>

            <p data-en="At EduMentra, in-person Arabic learning brings together guided lessons, communication practice, and opportunities to explore Egyptian culture. Discover a learning experience shaped around your goals, level, and interests at our centre in Nasr City, Cairo."
               data-ar="في إديو منترا، يجمع تعلم اللغة العربية حضوريًا بين الدروس الموجهة وممارسة التواصل وفرص اكتشاف الثقافة المصرية. اكتشف تجربة تعليمية تراعي أهدافك ومستواك واهتماماتك في مركزنا بمدينة نصر، القاهرة."
               data-zh="在 EduMentra，阿拉伯语面授学习结合了指导课程、交流练习以及探索埃及文化的机会。在我们位于开罗纳斯尔城的学习中心，体验符合个人目标、水平和兴趣的学习方式。">

                At EduMentra, in-person Arabic learning brings together guided lessons, communication practice, and opportunities to explore Egyptian culture. Discover a learning experience shaped around your goals, level, and interests at our centre in Nasr City, Cairo.

            </p>

        </div>

        <div class="onsite-features-grid">

            <article class="onsite-feature-card feature-arabic">

                <div class="onsite-feature-image"
                     aria-hidden="true"></div>

                <div class="onsite-feature-overlay"
                     aria-hidden="true"></div>

                <div class="onsite-feature-top">

                    <div class="onsite-feature-icon">
                        <i class="fas fa-comments"
                           aria-hidden="true"></i>
                    </div>

                    <span class="onsite-feature-number"
                          aria-hidden="true">01</span>

                </div>

                <div class="onsite-feature-content">

                    <h3 data-en="Practise Arabic Through Real Communication"
                        data-ar="مارس اللغة العربية من خلال التواصل الحقيقي"
                        data-zh="通过真实交流练习阿拉伯语">
                        Practise Arabic Through Real Communication
                    </h3>

                    <p data-en="Build your Arabic communication skills through speaking activities, face-to-face conversations, listening exercises, and practical classroom tasks. Put what you learn into practice and develop confidence using Arabic."
                       data-ar="طوّر مهارات التواصل باللغة العربية من خلال أنشطة التحدث والمحادثات المباشرة وتدريبات الاستماع والأنشطة الصفية العملية. طبّق ما تتعلمه واكتسب الثقة في استخدام اللغة العربية."
                       data-zh="通过口语活动、面对面对话、听力练习和课堂实践任务提升阿拉伯语交流能力。将所学知识运用到实践中，逐步建立使用阿拉伯语的信心。">

                        Build your Arabic communication skills through speaking activities, face-to-face conversations, listening exercises, and practical classroom tasks. Put what you learn into practice and develop confidence using Arabic.

                    </p>

                </div>

            </article>

             <article class="onsite-feature-card feature-environment">

                <div class="onsite-feature-image"
                     aria-hidden="true"></div>

                <div class="onsite-feature-overlay"
                     aria-hidden="true"></div>

                <div class="onsite-feature-top">

                    <div class="onsite-feature-icon">
                        <i class="fas fa-graduation-cap"
                           aria-hidden="true"></i>
                    </div>

                    <span class="onsite-feature-number"
                          aria-hidden="true">02</span>

                </div>

                <div class="onsite-feature-content">

                    <h3 data-en="Face-to-Face Arabic Learning in Cairo"
                        data-ar="تعلم اللغة العربية وجهًا لوجه في القاهرة"
                        data-zh="在开罗面对面学习阿拉伯语">
                        Face-to-Face Arabic Learning in Cairo
                    </h3>

                    <p data-en="Learn in person at EduMentra's learning centre in Nasr City. Benefit from direct interaction, guided classroom activities, and opportunities to ask questions and practise Arabic with your instructor."
                       data-ar="تعلّم حضوريًا في مركز إديو منترا بمدينة نصر. استفد من التفاعل المباشر والأنشطة الصفية الموجهة وفرص طرح الأسئلة وممارسة اللغة العربية مع المعلم."
                       data-zh="在 EduMentra 位于纳斯尔城的学习中心参加面授课程。通过直接互动、课堂指导活动以及向教师提问和练习阿拉伯语的机会，丰富学习体验。">

                        Learn in person at EduMentra's learning centre in Nasr City. Benefit from direct interaction, guided classroom activities, and opportunities to ask questions and practise Arabic with your instructor.

                    </p>

                </div>

            </article>

             <article class="onsite-feature-card feature-support">

                <div class="onsite-feature-image"
                     aria-hidden="true"></div>

                <div class="onsite-feature-overlay"
                     aria-hidden="true"></div>

                <div class="onsite-feature-top">

                    <div class="onsite-feature-icon">
                        <i class="fas fa-shield-heart"
                           aria-hidden="true"></i>
                    </div>

                    <span class="onsite-feature-number"
                          aria-hidden="true">03</span>

                </div>

                <div class="onsite-feature-content">

                    <h3 data-en="Guided Learning at Your Own Pace"
                        data-ar="تعلم موجه بالسرعة التي تناسبك"
                        data-zh="按照自己的节奏进行指导式学习">
                        Guided Learning at Your Own Pace
                    </h3>

                    <p data-en="Build your Arabic skills through structured learning activities that take your previous experience and current proficiency into account. Develop your understanding step by step with guidance throughout your programme."
                       data-ar="طوّر مهاراتك في اللغة العربية من خلال أنشطة تعليمية منظمة تراعي خبرتك السابقة ومستواك الحالي. عزز فهمك خطوة بخطوة من خلال التوجيه خلال برنامجك التعليمي."
                       data-zh="通过结构化的学习活动提升阿拉伯语能力，并考虑您以往的学习经验和当前水平。在课程指导下逐步加深理解。">

                        Build your Arabic skills through structured learning activities that take your previous experience and current proficiency into account. Develop your understanding step by step with guidance throughout your programme.

                    </p>

                </div>

            </article>

             <article class="onsite-feature-card feature-community">

                <div class="onsite-feature-image"
                     aria-hidden="true"></div>

                <div class="onsite-feature-overlay"
                     aria-hidden="true"></div>

                <div class="onsite-feature-top">

                    <div class="onsite-feature-icon">
                        <i class="fas fa-users"
                           aria-hidden="true"></i>
                    </div>

                    <span class="onsite-feature-number"
                          aria-hidden="true">04</span>

                </div>

                <div class="onsite-feature-content">

                    <h3 data-en="Individual and Group Arabic Programmes"
                        data-ar="برامج اللغة العربية الفردية والجماعية"
                        data-zh="个人与小组阿拉伯语课程">
                        Individual and Group Arabic Programmes
                    </h3>

                    <p data-en="Explore individual and group learning options based on your preferences and educational goals. Whether you prefer focused personal learning or shared classroom activities, discuss the available programme format with our team."
                       data-ar="استكشف خيارات التعلم الفردي والجماعي وفقًا لتفضيلاتك وأهدافك التعليمية. سواء كنت تفضل التعلم الفردي المركّز أو الأنشطة الصفية المشتركة، يمكنك الاستفسار من فريقنا عن أنظمة البرامج المتاحة."
                       data-zh="根据您的偏好和学习目标，了解个人或小组学习方式。无论您更喜欢专注的个人学习还是共同参与课堂活动，都可以向我们的团队咨询可选课程形式。">

                        Explore individual and group learning options based on your preferences and educational goals. Whether you prefer focused personal learning or shared classroom activities, discuss the available programme format with our team.

                    </p>

                </div>

            </article>

             <article class="onsite-feature-card feature-culture">

                <div class="onsite-feature-image"
                     aria-hidden="true"></div>

                <div class="onsite-feature-overlay"
                     aria-hidden="true"></div>

                <div class="onsite-feature-top">

                    <div class="onsite-feature-icon">
                        <i class="fas fa-landmark"
                           aria-hidden="true"></i>
                    </div>

                    <span class="onsite-feature-number"
                          aria-hidden="true">05</span>

                </div>

                <div class="onsite-feature-content">

                    <h3 data-en="Connect Arabic Learning with Egyptian Culture"
                        data-ar="اربط تعلم العربية بالثقافة المصرية"
                        data-zh="将阿拉伯语学习与埃及文化相结合">
                        Connect Arabic Learning with Egyptian Culture
                    </h3>

                    <p data-en="Go beyond vocabulary and grammar by exploring the language in its cultural context. For learners focusing on Egyptian Arabic, cultural activities have included conversation clubs, Arabic films, cooking classes, cultural outings, and local events."
                       data-ar="تجاوز تعلم المفردات والقواعد من خلال اكتشاف اللغة في سياقها الثقافي. وبالنسبة للمتعلمين المهتمين بالعامية المصرية، شملت الأنشطة الثقافية نوادي المحادثة والأفلام العربية ودروس الطهي والجولات الثقافية والفعاليات المحلية."
                       data-zh="通过文化背景探索语言，不局限于词汇和语法。对于学习埃及阿拉伯语的学员，文化活动曾包括会话俱乐部、阿拉伯语电影、烹饪课程、文化参观和当地活动。">

                        Go beyond vocabulary and grammar by exploring the language in its cultural context. For learners focusing on Egyptian Arabic, cultural activities have included conversation clubs, Arabic films, cooking classes, cultural outings, and local events.

                    </p>

                </div>

            </article>

             <article class="onsite-feature-card feature-guidance">

                <div class="onsite-feature-image"
                     aria-hidden="true"></div>

                <div class="onsite-feature-overlay"
                     aria-hidden="true"></div>

                <div class="onsite-feature-top">

                    <div class="onsite-feature-icon">
                        <i class="fas fa-compass"
                           aria-hidden="true"></i>
                    </div>

                    <span class="onsite-feature-number"
                          aria-hidden="true">06</span>

                </div>

                <div class="onsite-feature-content">

                    <h3 data-en="A Learning Path Shaped Around Your Goals"
                        data-ar="مسار تعليمي يتناسب مع أهدافك"
                        data-zh="根据您的目标规划学习路径">
                        A Learning Path Shaped Around Your Goals
                    </h3>

                    <p data-en="Choose an Arabic learning direction that reflects your interests, proficiency level, and communication needs. Whether you want to improve everyday Arabic, study Modern Standard Arabic, or explore Egyptian Arabic, discuss the suitable learning path with EduMentra."
                       data-ar="اختر مسارًا لتعلم اللغة العربية يعكس اهتماماتك ومستواك واحتياجاتك في التواصل. سواء كنت ترغب في تحسين العربية اليومية أو دراسة العربية الفصحى أو تعلم العامية المصرية، ناقش المسار المناسب مع إديو منترا."
                       data-zh="选择符合您兴趣、语言水平和交流需求的阿拉伯语学习方向。无论您想提升日常阿拉伯语、学习现代标准阿拉伯语，还是探索埃及方言，都可以与 EduMentra 讨论合适的学习路径。">

                        Choose an Arabic learning direction that reflects your interests, proficiency level, and communication needs. Whether you want to improve everyday Arabic, study Modern Standard Arabic, or explore Egyptian Arabic, discuss the suitable learning path with EduMentra.

                    </p>

                </div>

            </article>

        </div>

    </div>

</section>

        {{-- About the program --}}
        <section class="onsite-lesson-section" id="programAbout" aria-labelledby="programAboutTitle">
            <div class="container">
                <div class="onsite-lesson-layout">
                    <div class="onsite-lesson-content">
                                        <div class="onsite-lesson-eyebrow">

                    <span aria-hidden="true"></span>

                    <p data-en="HOW YOU LEARN WITH EDUMENTRA"
                       data-ar="كيف تتعلم مع إديو منترا"
                       data-zh="了解您在 EDUMENTRA 的学习方式">
                        HOW YOU LEARN WITH EDUMENTRA
                    </p>

                </div>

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
