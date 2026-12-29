<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>About EduMentra | Arabic Language Learning Centre in Cairo</title>

    <meta
      name="description"
      content="Discover EduMentra Learning Centre in Cairo, offering Arabic language education for non-native speakers through engaging on-site and online learning programmes."
    />

    <meta
      name="keywords"
      content="EduMentra, Arabic language learning centre Cairo, learn Arabic in Egypt, Arabic courses for foreigners, Arabic language courses, online Arabic classes, Egyptian Arabic, Modern Standard Arabic, Quran and Tajweed, Arabic for non-native speakers"
    />

    <meta name="author" content="EduMentra Learning Centre" />
    <meta name="publisher" content="EduMentra Learning Centre" />

    <meta
      name="robots"
      content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1"
    />
    <meta name="googlebot" content="index, follow" />

    <link rel="canonical" href="{{ url()->current() }}" />

    <meta name="theme-color" content="#06372F" />
    <meta name="msapplication-TileColor" content="#06372F" />

    <link rel="icon" type="image/png" href="{{ Vite::asset('resources/images/logo.png') }}" />
    <link rel="apple-touch-icon" href="{{ Vite::asset('resources/images/logo.png') }}" />

    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="EduMentra Learning Centre" />
    <meta
      property="og:title"
      content="About EduMentra | Arabic Language Learning Centre in Cairo"
    />
    <meta
      property="og:description"
      content="Learn more about EduMentra, our vision, mission and approach to Arabic language education for non-native speakers in Cairo."
    />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta
      property="og:image"
      content="{{ Vite::asset('resources/images/logo.png') }}"
    />
    <meta
      property="og:image:secure_url"
      content="{{ Vite::asset('resources/images/logo.png') }}"
    />
    <meta property="og:image:type" content="image/jpeg" />
    <meta
      property="og:image:alt"
      content="EduMentra Learning Centre - Arabic language education in Cairo"
    />
    <meta property="og:locale" content="en_US" />

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta
      name="twitter:title"
      content="About EduMentra | Arabic Language Learning Centre"
    />
    <meta
      name="twitter:description"
      content="Discover EduMentra's approach to Arabic language education, cultural learning and professional development in Cairo."
    />
    <meta
      name="twitter:image"
      content="{{ Vite::asset('resources/images/logo.png') }}"
    />
    <meta
      name="twitter:image:alt"
      content="EduMentra Learning Centre in Cairo"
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


    <script type="application/ld+json">
      {
        "@@context": "https://schema.org",
        "@type": "EducationalOrganization",
        "name": "EduMentra Learning Centre",
        "url": "{{ url('/') }}",
        "logo": "{{ Vite::asset('resources/images/logo.png') }}",
        "image": "{{ Vite::asset('resources/images/logo.png') }}",
        "description": "EduMentra Learning Centre provides Arabic language education for non-native speakers through on-site and online learning programmes in Cairo, Egypt.",
        "email": "info@edumentra.org",
        "telephone": "+201130947464",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "16 Obour Buildings, Floor 6, Salah Salem Street",
          "addressLocality": "Cairo",
          "addressCountry": "EG"
        },
        "areaServed": [
          {
            "@type": "Country",
            "name": "Egypt"
          }
        ],
        "knowsAbout": [
          "Arabic Language Education",
          "Modern Standard Arabic",
          "Egyptian Colloquial Arabic",
          "Quran Recitation",
          "Tajweed",
          "Teacher Development"
        ]
      }
    </script>
  </head>

  <body>
    @include('frontend.partials.Navbar')

    <main>
      <section class="about-hero" id="aboutHero">
        <div class="about-hero-bg" aria-hidden="true"></div>
        <div class="about-hero-overlay" aria-hidden="true"></div>
        <div class="about-hero-pattern" aria-hidden="true"></div>

        <div class="container">
          <div class="about-hero-content">


            <div class="about-hero-eyebrow">
              <span aria-hidden="true"></span>

              <p
                data-en="GET TO KNOW EDUMENTRA"
                data-ar="تعرّف على إديو منترا"
                data-zh="了解 EDUMENTRA"
              >
                GET TO KNOW EDUMENTRA
              </p>

              <span aria-hidden="true"></span>
            </div>

            <h1
              data-en="Connecting People Through <span>Arabic Education & Culture</span>"
              data-ar="نربط الناس من خلال <span>تعليم اللغة العربية والثقافة</span>"
              data-zh="通过<span>阿拉伯语教育与文化</span>连接彼此"
            >
              Connecting People Through
              <span>Arabic Education & Culture</span>
            </h1>

            <p
              class="about-hero-description"
              data-en="Discover the vision, values, and passion behind EduMentra — a learning centre in Cairo dedicated to Arabic language education for non-native speakers, cultural understanding, and meaningful connections."
              data-ar="اكتشف الرؤية والقيم والشغف وراء إديو منترا، مركز تعليمي في القاهرة متخصص في تعليم اللغة العربية لغير الناطقين بها، وتعزيز الفهم الثقافي وبناء روابط هادفة."
              data-zh="探索 EduMentra 背后的愿景、价值观与热情。我们是一家位于开罗的学习中心，致力于为非阿拉伯语母语者提供阿拉伯语教育，促进文化理解并建立有意义的联系。"
            >
              Discover the vision, values, and passion behind EduMentra — a
              learning centre in Cairo dedicated to Arabic language education
              for non-native speakers, cultural understanding, and meaningful
              connections.
            </p>

            <a href="#whoWeAre" class="about-hero-btn">
              <span
                data-en="Discover Our Story"
                data-ar="اكتشف قصتنا"
                data-zh="探索我们的故事"
              >
                Discover Our Story
              </span>

              <i class="fas fa-arrow-down" aria-hidden="true"></i>
            </a>
          </div>

          <div class="about-hero-bottom">
            <span
              data-en="LEARN. CONNECT. GROW."
              data-ar="تعلّم. تواصل. انمُ."
              data-zh="学习 · 连接 · 成长"
            >
              LEARN. CONNECT. GROW.
            </span>

            <div class="about-hero-bottom-line" aria-hidden="true"></div>

            <span>EDUMENTRA © 2026</span>
          </div>
        </div>
      </section>

      <section class="about-who-section" id="whoWeAre">
        <div class="container">
          <div class="about-who-layout">
             <div class="about-who-content">
              <div class="about-who-label">
                <span class="about-who-number">01</span>
                <span class="about-who-line"></span>

                <span
                  class="about-who-label-text"
                  data-en="WHO WE ARE"
                  data-ar="من نحن"
                  data-zh="关于我们"
                >
                  WHO WE ARE
                </span>
              </div>

              <h2
                data-en="Learning that connects people and <span>possibilities</span>"
                data-ar="تعليم يربط بين الناس و<span>الفرص والإمكانيات</span>"
                data-zh="让学习连接人与<span>无限可能</span>"
              >
                Learning that connects people and
                <span>possibilities</span>
              </h2>

              <div class="about-who-description">
                <p
                  data-en="EduMentra is an education and development company based in Cairo, Egypt, offering Arabic language education for non-native speakers alongside cultural learning, professional development, and educational services. Our goal is to create meaningful learning experiences that connect people, languages, cultures, and opportunities."
                  data-ar="إديو منترا هي شركة تعليم وتطوير مقرها القاهرة، مصر، تقدم تعليم اللغة العربية لغير الناطقين بها، إلى جانب التعلم الثقافي والتطوير المهني والخدمات التعليمية. نهدف إلى تقديم تجارب تعليمية هادفة تربط بين الناس واللغات والثقافات والفرص."
                  data-zh="EduMentra 是一家位于埃及开罗的教育与发展公司，为非阿拉伯语母语者提供阿拉伯语教育，同时开展文化学习、专业发展及教育服务。我们的目标是创造有意义的学习体验，连接人们、语言、文化与机遇。"
                >
                  EduMentra is an education and development company based in
                  Cairo, Egypt, offering Arabic language education for
                  non-native speakers alongside cultural learning, professional
                  development, and educational services. Our goal is to create
                  meaningful learning experiences that connect people,
                  languages, cultures, and opportunities.
                </p>

                <p
                  data-en="We bring together language education, cultural learning, professional development, and educational services under one integrated vision: making education practical, engaging, accessible, and relevant to real life."
                  data-ar="نجمع بين تعليم اللغات والتعلم الثقافي والتطوير المهني والخدمات التعليمية تحت رؤية متكاملة واحدة: جعل التعليم عمليًا وتفاعليًا ومتاحًا ومرتبطًا بالحياة الواقعية."
                  data-zh="我们将语言教育、文化学习、专业发展和教育服务融入一个整体愿景：让教育更实用、更有吸引力、更易获得，并与现实生活紧密相连。"
                >
                  We bring together language education, cultural learning,
                  professional development, and educational services under one
                  integrated vision: making education practical, engaging,
                  accessible, and relevant to real life.
                </p>

                <p
                  data-en="Through our Cairo learning centre and online programmes, EduMentra welcomes learners from different backgrounds and nationalities. We serve children, teens, and adults, with learning pathways shaped around their age, goals, proficiency, and real-life needs."
                  data-ar="من خلال مركزنا التعليمي في القاهرة وبرامجنا عبر الإنترنت، ترحب إديو منترا بالمتعلمين من خلفيات وجنسيات مختلفة. نقدم خدماتنا للأطفال والمراهقين والبالغين، مع مسارات تعليمية تتناسب مع أعمارهم وأهدافهم ومستوياتهم واحتياجاتهم في الحياة الواقعية."
                  data-zh="通过我们位于开罗的学习中心和在线课程，EduMentra 欢迎来自不同背景和国籍的学习者。我们服务于儿童、青少年和成年人，并根据他们的年龄、目标、水平及实际需求设计学习路径。"
                >
                  Through our Cairo learning centre and online programmes,
                  EduMentra welcomes learners from different backgrounds and
                  nationalities. We serve children, teens, and adults, with
                  learning pathways shaped around their age, goals, proficiency,
                  and real-life needs.
                </p>
              </div>

              <div class="about-who-quote">
                <div class="about-who-quote-icon" aria-hidden="true">
                  <i class="fas fa-quote-left"></i>
                </div>

                <blockquote
                  data-en="Learning should go beyond acquiring information. It should empower people to communicate, grow, and unlock new opportunities."
                  data-ar="يجب أن يتجاوز التعلم مجرد اكتساب المعلومات، بل ينبغي أن يمكّن الأفراد من التواصل والنمو وفتح آفاق جديدة من الفرص."
                  data-zh="学习不应止于获取信息，更应该帮助人们交流、成长并开启新的机遇。"
                >
                  Learning should go beyond acquiring information. It should
                  empower people to communicate, grow, and unlock new
                  opportunities.
                </blockquote>

                <div class="about-who-quote-line"></div>
              </div>
            </div>

             <div class="about-who-visual">
              <div class="about-who-main-image">
                <img
                  src="{{ Vite::asset('resources/images/about-us.png') }}"
                  alt="Students learning Arabic in an educational environment at EduMentra in Cairo"
                  loading="lazy"
                  decoding="async"
                  width="700"
                  height="850"
                />
              </div>

              <div class="about-who-image-accent" aria-hidden="true"></div>

              <div class="about-who-floating-card">
                <div class="about-who-floating-icon" aria-hidden="true">
                  <i class="fas fa-globe"></i>
                </div>

                <div>
                  <strong
                    data-en="A World of Learning"
                    data-ar="عالم من التعلم"
                    data-zh="广阔的学习世界"
                  >
                    A World of Learning
                  </strong>

                  <span
                    data-en="Connecting knowledge, people & cultures"
                    data-ar="نربط المعرفة والناس والثقافات"
                    data-zh="连接知识、人群与文化"
                  >
                    Connecting knowledge, people & cultures
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="founder-section" id="founderProfile">
        <div class="container">
           <div class="founder-header">
            <div class="founder-label">
              <span class="founder-number">02</span>
              <span class="founder-label-line"></span>

              <span
                data-en="FOUNDER'S PROFILE"
                data-ar="نبذة عن المؤسسة"
                data-zh="创始人简介"
              >
                FOUNDER'S PROFILE
              </span>
            </div>

            <h2
              data-en="The Leadership Behind <span>EduMentra's Vision</span>"
              data-ar="القيادة وراء <span>رؤية إديو منترا</span>"
              data-zh="引领<span>EduMentra 愿景</span>的领导力量"
            >
              The Leadership Behind
              <span>EduMentra's Vision</span>
            </h2>

            <p
              data-en="Meet the educational leadership and experience shaping our vision for language learning and development."
              data-ar="تعرّف على الخبرة والقيادة التعليمية التي تشكل رؤيتنا في تعلم اللغات والتطوير."
              data-zh="了解塑造我们语言学习与教育发展愿景的专业领导力量。"
            >
              Meet the educational leadership and experience shaping our vision
              for language learning and development.
            </p>
          </div>

           <div class="founder-profile-layout">
             <div class="founder-visual">
              <div class="founder-image-frame">
                <img
                  src="{{ Vite::asset('resources/images/Dr-hend.jpg') }}"
                  alt="Hend A. Elkhayyal, Founder and CEO of EduMentra Learning Centre in Cairo"
                  loading="lazy"
                  decoding="async"
                  width="600"
                  height="750"
                />
              </div>

              <div class="founder-image-decoration" aria-hidden="true"></div>

              <div class="founder-image-caption">
                <span class="founder-caption-icon" aria-hidden="true">
                  <i class="fas fa-quote-left"></i>
                </span>

                <div>
                  <strong>Hend A. Elkhayyal</strong>

                  <span
                    data-en="Founder & CEO, EduMentra"
                    data-ar="المؤسسة والرئيس التنفيذي لإديو منترا"
                    data-zh="EduMentra 创始人兼首席执行官"
                  >
                    Founder & CEO, EduMentra
                  </span>
                </div>
              </div>

              <div class="founder-vertical-text" aria-hidden="true">
                EDUMENTRA · LEADERSHIP · EDUCATION
              </div>
            </div>

            <!-- Founder Information -->
            <div class="founder-content">
              <span
                class="founder-role"
                data-en="FOUNDER & CEO, EDUMENTRA"
                data-ar="المؤسسة والرئيس التنفيذي لإديو منترا"
                data-zh="EDUMENTRA 创始人兼首席执行官"
              >
                FOUNDER & CEO, EDUMENTRA
              </span>

              <h3>Hend A. Elkhayyal</h3>

              <p
                class="founder-professional-title"
                data-en="Educator | IELTS Trainer | Teacher Trainer | Education Entrepreneur"
                data-ar="تربوية | مدربة IELTS | مدربة معلمين | رائدة أعمال في مجال التعليم"
                data-zh="教育工作者 | IELTS 培训师 | 教师培训师 | 教育企业家"
              >
                Educator | IELTS Trainer | Teacher Trainer | Education
                Entrepreneur
              </p>

              <div class="founder-biography">
                <p
                  data-en="Hend A. Elkhayyal is an education entrepreneur and experienced educator with over 25 years of professional experience in English language education, ESL, SAT, and IGCSE. Her background includes 15 years of IELTS training and 13 years of teacher training. She holds the Cambridge CELTA qualification and has professional experience in Egypt, Paris, and Jeddah."
                  data-ar="هند أ. الخيال رائدة أعمال في مجال التعليم وتربوية تمتلك خبرة مهنية تزيد على 25 عامًا في تعليم اللغة الإنجليزية وESL وSAT وIGCSE. تشمل خبرتها 15 عامًا في تدريب IELTS و13 عامًا في تدريب المعلمين. وهي حاصلة على مؤهل Cambridge CELTA، وتمتلك خبرة مهنية في مصر وباريس وجدة."
                  data-zh="Hend A. Elkhayyal 是一位教育企业家和资深教育工作者，在英语教育、ESL、SAT 和 IGCSE 领域拥有超过 25 年的专业经验。她拥有 15 年 IELTS 培训经验和 13 年教师培训经验，并持有 Cambridge CELTA 资格，曾在埃及、巴黎和吉达开展教育工作。"
                >
                  Hend A. Elkhayyal is an education entrepreneur and experienced
                  educator with over 25 years of professional experience in
                  English language education, ESL, SAT, and IGCSE. Her
                  background includes 15 years of IELTS training and 13 years of
                  teacher training. She holds the Cambridge CELTA qualification
                  and has professional experience in Egypt, Paris, and Jeddah.
                </p>

             <p
  data-en="She is the founder of Bright-On English Academy and CEO & Co-Founder of Alpha Z Schools and Alpha Z Training Academy for teachers' professional development Programs. This experience brings to EduMentra a practical understanding of language training, school leadership, teacher development, programme design, and educational operations. She holds a Master's degree in Educational Leadership from Liverpool John Moores University, London."
  data-ar="وهي مؤسسة Bright-On English Academy والرئيسة التنفيذية والشريكة المؤسسة لكل من Alpha Z Schools وAlpha Z Training Academy لبرامج التطوير المهني للمعلمين. وتضيف هذه الخبرات إلى إديو منترا فهمًا عمليًا لتدريب اللغات والقيادة المدرسية وتطوير المعلمين وتصميم البرامج والعمليات التعليمية. كما أنها حاصلة على درجة الماجستير في القيادة التعليمية من جامعة Liverpool John Moores في لندن."
  data-zh="她是 Bright-On English Academy 的创办人，也是 Alpha Z Schools 和 Alpha Z Training Academy（教师专业发展项目）的首席执行官兼联合创办人。这些经历为 EduMentra 带来了语言培训、学校领导、教师发展、课程设计和教育运营方面的实践经验。她拥有利物浦约翰摩尔斯大学的教育领导力硕士学位。"
>
  She is the founder of Bright-On English Academy and CEO &
  Co-Founder of Alpha Z Schools and Alpha Z Training Academy
  for teachers' professional development Programs. This
  experience brings to EduMentra a practical understanding of
  language training, school leadership, teacher development,
  programme design, and educational operations. She holds a
  Master's degree in Educational Leadership from Liverpool
  John Moores University, London.
</p>
              </div>

               <div class="founder-milestones">
                <div class="founder-milestones-heading">
                  <span
                    data-en="PROFESSIONAL MILESTONES"
                    data-ar="محطات مهنية بارزة"
                    data-zh="职业里程碑"
                  >
                    PROFESSIONAL MILESTONES
                  </span>
                </div>

                <div class="founder-stats-grid">
                  <div class="founder-stat">
                    <strong>25<span>+</span></strong>

                    <p
                      data-en="Years in Education"
                      data-ar="عامًا في التعليم"
                      data-zh="年教育经验"
                    >
                      Years in Education
                    </p>
                  </div>

                  <div class="founder-stat">
                    <strong>15</strong>

                    <p
                      data-en="Years in IELTS Training"
                      data-ar="عامًا في تدريب IELTS"
                      data-zh="年 IELTS 培训经验"
                    >
                      Years in IELTS Training
                    </p>
                  </div>

                  <div class="founder-stat">
                    <strong>13</strong>

                    <p
                      data-en="Years in Teacher Training"
                      data-ar="عامًا في تدريب المعلمين"
                      data-zh="年教师培训经验"
                    >
                      Years in Teacher Training
                    </p>
                  </div>

                  <div class="founder-stat founder-stat-celta">
                    <strong>CELTA</strong>

                    <p
                      data-en="Cambridge Qualification"
                      data-ar="مؤهل كامبريدج"
                      data-zh="剑桥资格认证"
                    >
                      Cambridge Qualification
                    </p>
                  </div>
                  <div class="founder-stat">
                              <strong>MA</strong>

                              <p
                                data-en="MA in Educational Leadership at Liverpool John Moores University"
                                data-ar="ماجستير في القيادة التعليمية من جامعة ليفربول جون مورز"
                                data-zh="利物浦约翰摩尔斯大学教育领导力硕士学位"
                              >
                                MA in Educational Leadership at Liverpool John Moores University
                              </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

           <div class="founder-vision">
            <div class="founder-vision-icon" aria-hidden="true">
              <i class="fas fa-lightbulb"></i>
            </div>

            <div class="founder-vision-content">
              <span
                data-en="HER VISION FOR EDUMENTRA"
                data-ar="رؤيتها لإديو منترا"
                data-zh="她对 EDUMENTRA 的愿景"
              >
                HER VISION FOR EDUMENTRA
              </span>

              <h3
                data-en="Building opportunities through <em>meaningful education.</em>"
                data-ar="بناء الفرص من خلال <em>تعليم هادف.</em>"
                data-zh="通过<em>有意义的教育</em>创造机遇。"
              >
                Building opportunities through
                <em>meaningful education.</em>
              </h3>

              <p
                data-en="To build an integrated education and development hub where language learning, cultural exchange, and professional growth meet. EduMentra aims to support children, teens, and adults while creating opportunities for educators and institutions to learn, collaborate, and grow."
                data-ar="بناء مركز متكامل للتعليم والتطوير يجمع بين تعلم اللغات والتبادل الثقافي والنمو المهني. وتهدف إديو منترا إلى دعم الأطفال والمراهقين والبالغين، مع توفير فرص للمعلمين والمؤسسات للتعلم والتعاون والتطور."
                data-zh="打造一个融合语言学习、文化交流与专业成长的综合教育发展中心。EduMentra 致力于支持儿童、青少年和成年人，同时为教育工作者及机构创造学习、合作与成长的机会。"
              >
                To build an integrated education and development hub where
                language learning, cultural exchange, and professional growth
                meet. EduMentra aims to support children, teens, and adults
                while creating opportunities for educators and institutions to
                learn, collaborate, and grow.
              </p>
            </div>

            <div class="founder-vision-decoration" aria-hidden="true">
              <i class="fas fa-graduation-cap"></i>
            </div>
          </div>

           <div class="edumentra-glance">
            <div class="glance-header">
              <div>
                <span
                  data-en="A SNAPSHOT OF OUR APPROACH"
                  data-ar="لمحة عن منهجنا"
                  data-zh="我们的教育理念概览"
                >
                  A SNAPSHOT OF OUR APPROACH
                </span>

                <h3
                  data-en="EduMentra <em>at a Glance</em>"
                  data-ar="إديو منترا <em>في لمحة</em>"
                  data-zh="<em>一览</em> EduMentra"
                >
                  EduMentra <em>at a Glance</em>
                </h3>
              </div>

              <p
                data-en="Discover who we serve, how we deliver our programmes, and the key learning areas that shape the EduMentra experience."
                data-ar="اكتشف الفئات التي نخدمها، وطرق تقديم برامجنا، وأهم مجالات التعلم التي تشكل تجربة إديو منترا."
                data-zh="了解我们的服务对象、课程提供方式，以及构成 EduMentra 学习体验的主要学习领域。"
              >
                Discover who we serve, how we deliver our programmes, and the
                key learning areas that shape the EduMentra experience.
              </p>
            </div>

            <div class="glance-grid">
               <div class="glance-card">
                <div class="glance-card-icon" aria-hidden="true">
                  <i class="fas fa-users"></i>
                </div>

                <strong>03</strong>

                <h4
                  data-en="Learner Age Groups"
                  data-ar="الفئات العمرية للمتعلمين"
                  data-zh="学习者年龄群体"
                >
                  Learner Age Groups
                </h4>

                <p
                  data-en="Children, teens, and adults"
                  data-ar="الأطفال والمراهقون والبالغون"
                  data-zh="儿童、青少年与成年人"
                >
                  Children, teens, and adults
                </p>
              </div>

               <div class="glance-card">
                <div class="glance-card-icon" aria-hidden="true">
                  <i class="fas fa-laptop-house"></i>
                </div>

                <strong>02</strong>

                <h4
                  data-en="Learning Modes"
                  data-ar="طرق التعلم"
                  data-zh="学习方式"
                >
                  Learning Modes
                </h4>

                <p
                  data-en="On-site in Cairo and online"
                  data-ar="حضوريًا في القاهرة وعبر الإنترنت"
                  data-zh="开罗线下学习及线上学习"
                >
                  On-site in Cairo and online
                </p>
              </div>

               <div class="glance-card">
                <div class="glance-card-icon" aria-hidden="true">
                  <i class="fas fa-language"></i>
                </div>

                <strong>04</strong>

                <h4
                  data-en="Arabic Learning Paths"
                  data-ar="مسارات تعلم اللغة العربية"
                  data-zh="阿拉伯语学习方向"
                >
                  Arabic Learning Paths
                </h4>

                <p
                  data-en="Modern Standard Arabic, Egyptian Arabic, Quran & Tajweed, and Business Arabic"
                  data-ar="العربية الفصحى، والعامية المصرية، والقرآن والتجويد، والعربية للأعمال"
                  data-zh="现代标准阿拉伯语、埃及阿拉伯语、古兰经与诵读规则、商务阿拉伯语"
                >
                  Modern Standard Arabic, Egyptian Arabic, Quran & Tajweed, and
                  Business Arabic
                </p>
              </div>

               <div class="glance-card">
                <div class="glance-card-icon" aria-hidden="true">
                  <i class="fas fa-layer-group"></i>
                </div>

                <strong>04</strong>

                <h4
                  data-en="Learning & Development Areas"
                  data-ar="مجالات التعلم والتطوير"
                  data-zh="学习与发展领域"
                >
                  Learning & Development Areas
                </h4>

                <p
                  data-en="Language education, Quranic learning, educator development, and cultural immersion"
                  data-ar="تعليم اللغات، والتعلم القرآني، وتطوير المعلمين، والانغماس الثقافي"
                  data-zh="语言教育、古兰经学习、教师发展及文化沉浸"
                >
                  Language education, Quranic learning, educator development,
                  and cultural immersion
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="about-direction-section" id="ourDirection">
        <div class="container">
           <div class="direction-header">
            <div class="direction-label">
              <span class="direction-number">03</span>
              <span class="direction-label-line"></span>

              <span
                data-en="OUR DIRECTION"
                data-ar="وجهتنا"
                data-zh="我们的方向"
              >
                OUR DIRECTION
              </span>
            </div>

            <h2
              data-en="A Clear Purpose. <span>A Wider Impact.</span>"
              data-ar="هدف واضح. <span>وتأثير أوسع.</span>"
              data-zh="明确的目标，<span>更广泛的影响。</span>"
            >
              A Clear Purpose.
              <span>A Wider Impact.</span>
            </h2>

            <p
              data-en="Our vision, mission, and values guide how we create meaningful educational experiences and opportunities for learners, educators, and communities."
              data-ar="تشكل رؤيتنا ورسالتنا وقيمنا الأساس الذي نعمل من خلاله على تقديم تجارب تعليمية هادفة وفرص للمتعلمين والمعلمين والمجتمعات."
              data-zh="我们的愿景、使命和价值观指引着我们，为学习者、教育工作者和社区创造有意义的教育体验与发展机会。"
            >
              Our vision, mission, and values guide how we create meaningful
              educational experiences and opportunities for learners, educators,
              and communities.
            </p>
          </div>

           <div class="direction-main-grid">
             <article class="direction-main-card direction-vision">
              <div class="direction-card-top">
                <div class="direction-icon" aria-hidden="true">
                  <i class="fas fa-eye"></i>
                </div>

                <span class="direction-card-number">01</span>
              </div>

              <span
                class="direction-card-label"
                data-en="OUR VISION"
                data-ar="رؤيتنا"
                data-zh="我们的愿景"
              >
                OUR VISION
              </span>

              <h3
                data-en="A Connected Future Through Education."
                data-ar="مستقبل مترابط من خلال التعليم."
                data-zh="通过教育连接未来。"
              >
                A Connected Future Through Education.
              </h3>

              <p
                data-en="To become a recognised regional hub for Arabic language education, cultural exchange, and professional development. We aspire to connect people and institutions through innovative learning experiences that build communication skills, cultural understanding, and opportunities for growth."
                data-ar="أن نصبح مركزًا إقليميًا معترفًا به في تعليم اللغة العربية والتبادل الثقافي والتطوير المهني. ونسعى إلى ربط الأفراد والمؤسسات من خلال تجارب تعليمية مبتكرة تنمي مهارات التواصل والفهم الثقافي وتفتح آفاقًا جديدة للنمو."
                data-zh="成为区域内备受认可的阿拉伯语教育、文化交流与专业发展中心。我们希望通过创新的学习体验连接个人与机构，培养沟通能力、文化理解力，并创造成长机会。"
              >
                To become a recognised regional hub for Arabic language
                education, cultural exchange, and professional development. We
                aspire to connect people and institutions through innovative
                learning experiences that build communication skills, cultural
                understanding, and opportunities for growth.
              </p>

              <div class="direction-card-decoration" aria-hidden="true">
                <i class="fas fa-globe"></i>
              </div>
            </article>

             <article class="direction-main-card direction-mission">
              <div class="direction-card-top">
                <div class="direction-icon" aria-hidden="true">
                  <i class="fas fa-bullseye"></i>
                </div>

                <span class="direction-card-number">02</span>
              </div>

              <span
                class="direction-card-label"
                data-en="OUR MISSION"
                data-ar="رسالتنا"
                data-zh="我们的使命"
              >
                OUR MISSION
              </span>

              <h3
                data-en="Making Learning Meaningful and Practical."
                data-ar="جعل التعلم هادفًا وعمليًا."
                data-zh="让学习更有意义、更贴近实践。"
              >
                Making Learning Meaningful and Practical.
              </h3>

              <p
                data-en="To deliver high-quality, learner-centred educational programmes and development services that combine practical Arabic language learning, cultural understanding, modern teaching methods, and professional expertise. We aim to make learning accessible, engaging, and relevant to real-life needs."
                data-ar="تقديم برامج تعليمية وخدمات تطويرية عالية الجودة تتمحور حول المتعلم، وتجمع بين تعلم اللغة العربية بشكل عملي والفهم الثقافي وأساليب التدريس الحديثة والخبرة المهنية. ونسعى إلى جعل التعلم متاحًا وتفاعليًا ومرتبطًا باحتياجات الحياة الواقعية."
                data-zh="提供以学习者为中心的高质量教育课程与发展服务，将实用阿拉伯语学习、文化理解、现代教学方法和专业经验相结合。我们致力于让学习更易获得、更具吸引力，并贴近现实生活需求。"
              >
                To deliver high-quality, learner-centred educational programmes
                and development services that combine practical Arabic language
                learning, cultural understanding, modern teaching methods, and
                professional expertise. We aim to make learning accessible,
                engaging, and relevant to real-life needs.
              </p>

              <div class="direction-card-decoration" aria-hidden="true">
                <i class="fas fa-compass"></i>
              </div>
            </article>
          </div>

           <div class="direction-values">
            <div class="direction-values-header">
              <div>
                <span
                  class="direction-card-label"
                  data-en="WHAT GUIDES US"
                  data-ar="ما يوجهنا"
                  data-zh="指引我们的价值观"
                >
                  WHAT GUIDES US
                </span>

                <h3
                  data-en="The Values Behind <span>Everything We Do</span>"
                  data-ar="القيم التي توجه <span>كل ما نقوم به</span>"
                  data-zh="贯穿<span>我们一切行动</span>的价值观"
                >
                  The Values Behind
                  <span>Everything We Do</span>
                </h3>
              </div>

              <p
                data-en="Our core values shape every decision, learning experience, and relationship. They reflect our commitment to quality education, cultural respect, and continuous growth."
                data-ar="تشكل قيمنا الأساسية كل قرار وتجربة تعليمية وعلاقة نبنيها. وهي تعكس التزامنا بجودة التعليم واحترام الثقافات والتطور المستمر."
                data-zh="我们的核心价值观塑造着每一个决策、学习体验和合作关系，体现了我们对优质教育、文化尊重和持续成长的承诺。"
              >
                Our core values shape every decision, learning experience, and
                relationship. They reflect our commitment to quality education,
                cultural respect, and continuous growth.
              </p>
            </div>

            <div class="direction-values-grid">
               <article class="direction-value-card">
                <span class="direction-value-number">01</span>

                <div class="direction-value-icon" aria-hidden="true">
                  <i class="fas fa-award"></i>
                </div>

                <h4 data-en="Excellence" data-ar="التميز" data-zh="卓越">
                  Excellence
                </h4>

                <p
                  data-en="Maintaining high standards in Arabic language education, teaching quality, and service delivery."
                  data-ar="الحفاظ على معايير عالية في تعليم اللغة العربية وجودة التدريس وتقديم الخدمات."
                  data-zh="在阿拉伯语教育、教学质量和服务交付方面保持高标准。"
                >
                  Maintaining high standards in Arabic language education,
                  teaching quality, and service delivery.
                </p>
              </article>

               <article class="direction-value-card">
                <span class="direction-value-number">02</span>

                <div class="direction-value-icon" aria-hidden="true">
                  <i class="fas fa-people-group"></i>
                </div>

                <h4 data-en="Inclusion" data-ar="الشمول" data-zh="包容">
                  Inclusion
                </h4>

                <p
                  data-en="Welcoming learners from diverse nationalities, cultures, ages, and backgrounds in a supportive learning environment."
                  data-ar="الترحيب بالمتعلمين من جنسيات وثقافات وأعمار وخلفيات متنوعة ضمن بيئة تعليمية داعمة."
                  data-zh="在支持性的学习环境中，欢迎来自不同国籍、文化、年龄和背景的学习者。"
                >
                  Welcoming learners from diverse nationalities, cultures, ages,
                  and backgrounds in a supportive learning environment.
                </p>
              </article>

               <article class="direction-value-card">
                <span class="direction-value-number">03</span>

                <div class="direction-value-icon" aria-hidden="true">
                  <i class="fas fa-lightbulb"></i>
                </div>

                <h4 data-en="Innovation" data-ar="الابتكار" data-zh="创新">
                  Innovation
                </h4>

                <p
                  data-en="Using creative teaching approaches and appropriate technology to improve learning experiences and outcomes."
                  data-ar="استخدام أساليب تدريس إبداعية وتكنولوجيا مناسبة لتحسين التجارب التعليمية ونتائج التعلم."
                  data-zh="运用创新教学方法和适当技术，提升学习体验与学习成果。"
                >
                  Using creative teaching approaches and appropriate technology
                  to improve learning experiences and outcomes.
                </p>
              </article>

               <article class="direction-value-card">
                <span class="direction-value-number">04</span>

                <div class="direction-value-icon" aria-hidden="true">
                  <i class="fas fa-hands-holding-circle"></i>
                </div>

                <h4
                  data-en="Practical Learning"
                  data-ar="التعلم العملي"
                  data-zh="实践学习"
                >
                  Practical Learning
                </h4>

                <p
                  data-en="Connecting language knowledge with everyday communication, real-life situations, and practical application."
                  data-ar="ربط المعرفة اللغوية بالتواصل اليومي والمواقف الحياتية والتطبيق العملي."
                  data-zh="将语言知识与日常交流、真实生活场景和实际应用相结合。"
                >
                  Connecting language knowledge with everyday communication,
                  real-life situations, and practical application.
                </p>
              </article>

               <article class="direction-value-card">
                <span class="direction-value-number">05</span>

                <div class="direction-value-icon" aria-hidden="true">
                  <i class="fas fa-earth-africa"></i>
                </div>

                <h4
                  data-en="Cultural Understanding"
                  data-ar="الفهم الثقافي"
                  data-zh="文化理解"
                >
                  Cultural Understanding
                </h4>

                <p
                  data-en="Encouraging dialogue, mutual respect, and meaningful cultural exchange through education."
                  data-ar="تشجيع الحوار والاحترام المتبادل والتبادل الثقافي الهادف من خلال التعليم."
                  data-zh="通过教育促进对话、相互尊重和有意义的文化交流。"
                >
                  Encouraging dialogue, mutual respect, and meaningful cultural
                  exchange through education.
                </p>
              </article>

               <article class="direction-value-card">
                <span class="direction-value-number">06</span>

                <div class="direction-value-icon" aria-hidden="true">
                  <i class="fas fa-arrow-trend-up"></i>
                </div>

                <h4
                  data-en="Continuous Development"
                  data-ar="التطوير المستمر"
                  data-zh="持续发展"
                >
                  Continuous Development
                </h4>

                <p
                  data-en="Promoting lifelong learning, professional development, and continuous improvement for learners and educators."
                  data-ar="تعزيز التعلم مدى الحياة والتطوير المهني والتحسين المستمر للمتعلمين والمعلمين."
                  data-zh="推动终身学习、专业发展，以及学习者和教育工作者的持续进步。"
                >
                  Promoting lifelong learning, professional development, and
                  continuous improvement for learners and educators.
                </p>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section class="about-services-section" id="ourServices">
        <div class="container">
           <div class="about-services-header">
            <div class="about-services-heading">
              <span
                class="about-section-label"
                data-en="04 | OUR SERVICES"
                data-ar="04 | خدماتنا"
                data-zh="04 | 我们的服务"
              >
                04 | OUR SERVICES
              </span>

              <h2
                data-en="Learning Designed Around Real Life."
                data-ar="تعلم مصمم ليتناسب مع الحياة الواقعية."
                data-zh="围绕真实生活设计的学习体验。"
              >
                Learning Designed Around Real Life.
              </h2>
            </div>

            <div class="about-services-intro">
              <p
                data-en="EduMentra offers structured and personalised language learning programmes, with a particular focus on Arabic for non-native speakers. Each learning experience is designed around learners’ goals, proficiency levels, and real-life communication needs."
                data-ar="تقدم EduMentra برامج منظمة وشخصية لتعلم اللغات، مع تركيز خاص على تعليم اللغة العربية لغير الناطقين بها. نصمم كل تجربة تعليمية وفقًا لأهداف المتعلمين ومستوياتهم واحتياجاتهم للتواصل في الحياة الواقعية."
                data-zh="EduMentra 提供系统化、个性化的语言学习课程，尤其专注于面向非母语者的阿拉伯语教学。每一段学习体验都围绕学习者的目标、语言水平以及真实生活中的沟通需求进行设计。"
              >
                EduMentra offers structured and personalised language learning
                programmes, with a particular focus on Arabic for non-native
                speakers. Each learning experience is designed around learners’
                goals, proficiency levels, and real-life communication needs.
              </p>
            </div>
          </div>

           <div class="about-programmes-wrapper">
            <div class="about-programmes-top">
              <div>
                <span
                  class="about-services-mini-label"
                  data-en="WHAT WE OFFER"
                  data-ar="ما نقدمه"
                  data-zh="我们的课程"
                >
                  WHAT WE OFFER
                </span>

                <h3
                  data-en="Programme Areas"
                  data-ar="مجالات البرامج"
                  data-zh="课程领域"
                >
                  Programme Areas
                </h3>
              </div>

              <span
                class="about-programmes-count"
                aria-label="8 programme areas"
              >
                08
              </span>
            </div>

            <div class="about-programmes-grid">
              <article class="about-programme-item">
                <span class="programme-number">01</span>

                <div class="programme-icon" aria-hidden="true">
                  <i class="fas fa-comments"></i>
                </div>

                <h4
                  data-en="Arabic for Everyday Life"
                  data-ar="العربية للحياة اليومية"
                  data-zh="日常生活阿拉伯语"
                >
                  Arabic for Everyday Life
                </h4>

                <p
                  data-en="Build confidence in everyday conversations and social situations through practical Arabic language learning."
                  data-ar="اكتسب الثقة في المحادثات والمواقف الاجتماعية اليومية من خلال تعلم اللغة العربية بطريقة عملية."
                  data-zh="通过实用的阿拉伯语学习，提升日常对话和社交场景中的沟通信心。"
                >
                  Build confidence in everyday conversations and social
                  situations through practical Arabic language learning.
                </p>
              </article>

              <article class="about-programme-item">
                <span class="programme-number">02</span>

                <div class="programme-icon" aria-hidden="true">
                  <i class="fas fa-graduation-cap"></i>
                </div>

                <h4
                  data-en="Arabic for Academic Study"
                  data-ar="العربية للدراسة الأكاديمية"
                  data-zh="学术阿拉伯语"
                >
                  Arabic for Academic Study
                </h4>

                <p
                  data-en="Develop Arabic language skills to support academic learning, educational goals, and further study."
                  data-ar="طور مهاراتك في اللغة العربية لدعم التعلم الأكاديمي وتحقيق أهدافك التعليمية ومواصلة الدراسة."
                  data-zh="培养阿拉伯语能力，以支持学术学习、教育目标和进一步深造。"
                >
                  Develop Arabic language skills to support academic learning,
                  educational goals, and further study.
                </p>
              </article>

              <article class="about-programme-item">
                <span class="programme-number">03</span>

                <div class="programme-icon" aria-hidden="true">
                  <i class="fas fa-briefcase"></i>
                </div>

                <h4
                  data-en="Professional & Workplace Arabic"
                  data-ar="العربية المهنية ولغة العمل"
                  data-zh="职场与专业阿拉伯语"
                >
                  Professional & Workplace Arabic
                </h4>

                <p
                  data-en="Develop the language skills needed to communicate more effectively in professional and workplace environments."
                  data-ar="طور المهارات اللغوية اللازمة للتواصل بفاعلية أكبر في بيئات العمل والمجالات المهنية."
                  data-zh="培养在专业环境和工作场所中进行有效沟通所需的语言技能。"
                >
                  Develop the language skills needed to communicate more
                  effectively in professional and workplace environments.
                </p>
              </article>

              <article class="about-programme-item">
                <span class="programme-number">04</span>

                <div class="programme-icon" aria-hidden="true">
                  <i class="fas fa-book-open"></i>
                </div>

                <h4
                  data-en="Modern Standard Arabic (Fusha)"
                  data-ar="اللغة العربية الفصحى"
                  data-zh="现代标准阿拉伯语（Fusha）"
                >
                  Modern Standard Arabic (Fusha)
                </h4>

                <p
                  data-en="Explore the foundations of Modern Standard Arabic and develop skills for reading, writing, and communication."
                  data-ar="تعرف على أساسيات اللغة العربية الفصحى وطور مهارات القراءة والكتابة والتواصل."
                  data-zh="学习现代标准阿拉伯语的基础知识，并培养阅读、写作和沟通能力。"
                >
                  Explore the foundations of Modern Standard Arabic and develop
                  skills for reading, writing, and communication.
                </p>
              </article>

              <article class="about-programme-item">
                <span class="programme-number">05</span>

                <div class="programme-icon" aria-hidden="true">
                  <i class="fas fa-city"></i>
                </div>

                <h4
                  data-en="Egyptian Colloquial Arabic"
                  data-ar="العامية المصرية"
                  data-zh="埃及方言阿拉伯语"
                >
                  Egyptian Colloquial Arabic
                </h4>

                <p
                  data-en="Learn everyday Egyptian expressions and develop the confidence to communicate with people in Egypt."
                  data-ar="تعلم التعبيرات المصرية المستخدمة في الحياة اليومية واكتسب الثقة للتواصل مع الناس في مصر."
                  data-zh="学习埃及日常生活中的常用表达，并增强与埃及当地人交流的信心。"
                >
                  Learn everyday Egyptian expressions and develop the confidence
                  to communicate with people in Egypt.
                </p>
              </article>

              <article class="about-programme-item">
                <span class="programme-number">06</span>

                <div class="programme-icon" aria-hidden="true">
                  <i class="fas fa-globe-africa"></i>
                </div>

                <h4
                  data-en="Arabic & Islamic Culture"
                  data-ar="الثقافة العربية والإسلامية"
                  data-zh="阿拉伯与伊斯兰文化"
                >
                  Arabic & Islamic Culture
                </h4>

                <p
                  data-en="Explore cultural perspectives and traditions that add context and meaning to the Arabic language learning experience."
                  data-ar="اكتشف الجوانب الثقافية والتقاليد التي تمنح تجربة تعلم اللغة العربية سياقًا ومعنى أعمق."
                  data-zh="探索文化视角与传统，为阿拉伯语学习体验增添背景与意义。"
                >
                  Explore cultural perspectives and traditions that add context
                  and meaning to the Arabic language learning experience.
                </p>
              </article>

              <article class="about-programme-item">
                <span class="programme-number">07</span>

                <div class="programme-icon" aria-hidden="true">
                  <i class="fas fa-user-friends"></i>
                </div>

                <h4
                  data-en="Individual & Group Programmes"
                  data-ar="البرامج الفردية والجماعية"
                  data-zh="个人与团体课程"
                >
                  Individual & Group Programmes
                </h4>

                <p
                  data-en="Choose individual or group learning options based on your preferences, learning style, and goals."
                  data-ar="اختر بين التعلم الفردي أو الجماعي وفقًا لتفضيلاتك وأسلوب التعلم والأهداف التي تسعى لتحقيقها."
                  data-zh="根据个人偏好、学习方式和目标，选择一对一或团体学习形式。"
                >
                  Choose individual or group learning options based on your
                  preferences, learning style, and goals.
                </p>
              </article>

              <article class="about-programme-item">
                <span class="programme-number">08</span>

                <div class="programme-icon" aria-hidden="true">
                  <i class="fas fa-laptop-house"></i>
                </div>

                <h4
                  data-en="Online & Face-to-Face Learning"
                  data-ar="التعلم عبر الإنترنت ووجهًا لوجه"
                  data-zh="线上与面对面学习"
                >
                  Online & Face-to-Face Learning
                </h4>

                <p
                  data-en="Choose between flexible online learning and face-to-face classes at our learning centre in Cairo."
                  data-ar="اختر بين التعلم المرن عبر الإنترنت والدروس الحضورية في مركزنا التعليمي بالقاهرة."
                  data-zh="选择灵活的线上学习，或在我们位于开罗的学习中心参加面对面课程。"
                >
                  Choose between flexible online learning and face-to-face
                  classes at our learning centre in Cairo.
                </p>
              </article>
            </div>
          </div>

           <div class="about-culture-experience">
            <div class="culture-experience-image">
              <img
                src="{{ Vite::asset('resources/images/education.png') }}"
                alt="Egyptian cultural activities and Arabic language learning experience"
                loading="lazy"
                decoding="async"
                width="800"
                height="950"
              />

              <div class="culture-image-overlay" aria-hidden="true"></div>

              <div class="culture-image-caption">
                <span
                  data-en="LANGUAGE MEETS CULTURE"
                  data-ar="حيث تلتقي اللغة بالثقافة"
                  data-zh="语言与文化相遇"
                >
                  LANGUAGE MEETS CULTURE
                </span>

                <h3
                  data-en="Experience Arabic Beyond the Classroom."
                  data-ar="عِش تجربة العربية خارج الفصل الدراسي."
                  data-zh="在课堂之外体验阿拉伯语。"
                >
                  Experience Arabic Beyond the Classroom.
                </h3>
              </div>

              <div class="culture-image-number" aria-hidden="true">01 / 02</div>
            </div>

            <div class="culture-experience-content">
              <span
                class="about-services-mini-label"
                data-en="A DISTINCTIVE LEARNING EXPERIENCE"
                data-ar="تجربة تعليمية مميزة"
                data-zh="独特的学习体验"
              >
                A DISTINCTIVE LEARNING EXPERIENCE
              </span>

              <h3
                data-en="Egyptian Arabic: Language Through Community & Culture"
                data-ar="العامية المصرية: اللغة من خلال المجتمع والثقافة"
                data-zh="埃及阿拉伯语：通过社区与文化学习语言"
              >
                Egyptian Arabic: Language Through Community & Culture
              </h3>

              <p
                data-en="For learners choosing Egyptian Colloquial Arabic, EduMentra presents language learning as a way to connect with Egyptian community and culture, extending the experience beyond classroom study. Activities have included conversation clubs, Arabic films, cultural outings, game nights, cooking classes, and local events."
                data-ar="بالنسبة للمتعلمين الذين يختارون دراسة العامية المصرية، تقدم EduMentra تعلم اللغة باعتباره وسيلة للتواصل مع المجتمع والثقافة المصرية، بما يتجاوز حدود الدراسة داخل الفصل. وقد شملت الأنشطة نوادي المحادثة والأفلام العربية والأنشطة الثقافية وأمسيات الألعاب ودروس الطهي والفعاليات المحلية."
                data-zh="对于选择学习埃及方言阿拉伯语的学习者，EduMentra 将语言学习视为了解埃及社区与文化的一种方式，让学习体验延伸至课堂之外。相关活动曾包括会话俱乐部、阿拉伯语电影、文化外出活动、游戏之夜、烹饪课程以及当地活动。"
              >
                For learners choosing Egyptian Colloquial Arabic, EduMentra
                presents language learning as a way to connect with Egyptian
                community and culture, extending the experience beyond classroom
                study. Activities have included conversation clubs, Arabic
                films, cultural outings, game nights, cooking classes, and local
                events.
              </p>

              <p
                class="culture-highlight-text"
                data-en="This approach can be especially valuable for learners living in Egypt who want to use Arabic in everyday social situations."
                data-ar="يمكن أن تكون هذه التجربة ذات قيمة خاصة للمتعلمين المقيمين في مصر والراغبين في استخدام العربية في المواقف الاجتماعية اليومية."
                data-zh="这种方式尤其适合居住在埃及、希望在日常社交场景中使用阿拉伯语的学习者。"
              >
                This approach can be especially valuable for learners living in
                Egypt who want to use Arabic in everyday social situations.
              </p>

              <div class="culture-activity-tags">
                <span>
                  <i class="fas fa-comments" aria-hidden="true"></i>
                  <p
                    data-en="Conversation Clubs"
                    data-ar="نوادي المحادثة"
                    data-zh="会话俱乐部"
                  >
                    Conversation Clubs
                  </p>
                </span>

                <span>
                  <i class="fas fa-film" aria-hidden="true"></i>
                  <p
                    data-en="Arabic Films"
                    data-ar="أفلام عربية"
                    data-zh="阿拉伯语电影"
                  >
                    Arabic Films
                  </p>
                </span>

                <span>
                  <i class="fas fa-map-marked-alt" aria-hidden="true"></i>
                  <p
                    data-en="Cultural Outings"
                    data-ar="رحلات ثقافية"
                    data-zh="文化外出活动"
                  >
                    Cultural Outings
                  </p>
                </span>

                <span>
                  <i class="fas fa-gamepad" aria-hidden="true"></i>
                  <p
                    data-en="Game Nights"
                    data-ar="أمسيات الألعاب"
                    data-zh="游戏之夜"
                  >
                    Game Nights
                  </p>
                </span>

                <span>
                  <i class="fas fa-utensils" aria-hidden="true"></i>
                  <p
                    data-en="Cooking Classes"
                    data-ar="دروس الطهي"
                    data-zh="烹饪课程"
                  >
                    Cooking Classes
                  </p>
                </span>

                <span>
                  <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                  <p
                    data-en="Local Events"
                    data-ar="فعاليات محلية"
                    data-zh="当地活动"
                  >
                    Local Events
                  </p>
                </span>
              </div>
            </div>
          </div>

           <div class="about-services-approach">
            <div class="approach-heading">
              <span
                class="about-services-mini-label"
                data-en="HOW WE LEARN"
                data-ar="كيف نتعلم"
                data-zh="我们的学习方式"
              >
                HOW WE LEARN
              </span>

              <h3
                data-en="A Learning Approach That Makes Every Step Count."
                data-ar="منهج تعليمي يجعل لكل خطوة قيمة."
                data-zh="让每一步学习都富有意义。"
              >
                A Learning Approach That Makes Every Step Count.
              </h3>

              <p
                data-en="Our approach brings together communication, interaction, practical application, and personalised learning pathways to support meaningful progress."
                data-ar="يجمع نهجنا بين التواصل والتفاعل والتطبيق العملي ومسارات التعلم المصممة وفقًا لاحتياجات كل متعلم، لدعم التقدم التعليمي الفعلي."
                data-zh="我们的教学方式融合沟通、互动、实践应用以及个性化学习路径，帮助学习者取得切实进步。"
              >
                Our approach brings together communication, interaction,
                practical application, and personalised learning pathways to
                support meaningful progress.
              </p>
            </div>

            <div class="approach-points">
              <article class="approach-point">
                <span>01</span>
                <i class="fas fa-comments" aria-hidden="true"></i>

                <h4 data-en="Communication" data-ar="التواصل" data-zh="沟通">
                  Communication
                </h4>
              </article>

              <article class="approach-point">
                <span>02</span>
                <i class="fas fa-people-arrows" aria-hidden="true"></i>

                <h4 data-en="Interaction" data-ar="التفاعل" data-zh="互动">
                  Interaction
                </h4>
              </article>

              <article class="approach-point">
                <span>03</span>
                <i class="fas fa-hands-helping" aria-hidden="true"></i>

                <h4
                  data-en="Practical Application"
                  data-ar="التطبيق العملي"
                  data-zh="实践应用"
                >
                  Practical Application
                </h4>
              </article>

              <article class="approach-point">
                <span>04</span>
                <i class="fas fa-route" aria-hidden="true"></i>

                <h4
                  data-en="Personalised Pathways"
                  data-ar="مسارات تعلم مخصصة"
                  data-zh="个性化学习路径"
                >
                  Personalised Pathways
                </h4>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section class="about-development-section" id="learningDevelopment">
        <div class="container">
          <div class="development-header">
            <div class="development-heading">
              <span
                class="about-section-label"
                data-en="05 | LEARNING AND DEVELOPMENT"
                data-ar="05 | التعلم والتطوير"
                data-zh="05 | 学习与发展"
              >
                05 | LEARNING AND DEVELOPMENT
              </span>

              <h2
                data-en="Supporting Learners and Educators."
                data-ar="دعم المتعلمين والمعلمين."
                data-zh="支持学习者与教育工作者。"
              >
                Supporting Learners and Educators.
              </h2>
            </div>

            <p
              data-en="At EduMentra, learning extends beyond language education. We aim to create meaningful opportunities for Quranic learning, educator development, professional growth, and the advancement of educational skills."
              data-ar="في EduMentra، يتجاوز التعلم حدود تعليم اللغات. نسعى إلى توفير فرص تعليمية هادفة للتعلم القرآني وتطوير المعلمين والنمو المهني وتنمية المهارات التعليمية."
              data-zh="在 EduMentra，学习不仅限于语言教育。我们致力于为古兰经学习、教师发展、职业成长以及教育技能提升创造有意义的机会。"
            >
              At EduMentra, learning extends beyond language education. We aim
              to create meaningful opportunities for Quranic learning, educator
              development, professional growth, and the advancement of
              educational skills.
            </p>
          </div>

           <article class="development-service-card quran-development-card">
            <div class="development-card-visual">
              <img
                src="{{ Vite::asset('resources/images/education-2.png') }}"
                alt="Quranic Arabic learning and guided Quran education"
                loading="lazy"
                decoding="async"
                width="800"
                height="950"
              />

              <div class="development-visual-overlay" aria-hidden="true"></div>

              <div class="development-visual-content">
                <span
                  data-en="01 / LEARN WITH PURPOSE"
                  data-ar="01 / تعلم بهدف"
                  data-zh="01 / 有目标地学习"
                >
                  01 / LEARN WITH PURPOSE
                </span>

                <h3
                  data-en="Quran & Islamic Learning"
                  data-ar="تعلم القرآن والدراسات الإسلامية"
                  data-zh="古兰经与伊斯兰学习"
                >
                  Quran & Islamic Learning
                </h3>

                <p
                  data-en="Develop your understanding through guided, structured, and meaningful learning experiences."
                  data-ar="عزز فهمك من خلال تجارب تعليمية منظمة وهادفة وموجهة."
                  data-zh="通过有指导、有系统且有意义的学习体验，加深理解。"
                >
                  Develop your understanding through guided, structured, and
                  meaningful learning experiences.
                </p>
              </div>

              <div class="development-visual-icon" aria-hidden="true">
                <i class="fas fa-book-open"></i>
              </div>
            </div>

            <div class="development-card-content">
              <span
                class="development-eyebrow"
                data-en="QURANIC EDUCATION"
                data-ar="التعليم القرآني"
                data-zh="古兰经教育"
              >
                QURANIC EDUCATION
              </span>

              <h3
                data-en="Quran and Islamic Learning"
                data-ar="تعلم القرآن والدراسات الإسلامية"
                data-zh="古兰经与伊斯兰学习"
              >
                Quran and Islamic Learning
              </h3>

              <p
                class="development-description"
                data-en="We provide learning opportunities for students interested in Quranic Arabic, Quran recitation, Tajweed, and developing a deeper understanding of Islamic learning."
                data-ar="نوفر فرصًا تعليمية للطلاب المهتمين باللغة العربية القرآنية وتلاوة القرآن الكريم والتجويد وتعميق فهمهم للعلوم الإسلامية."
                data-zh="我们为希望学习古兰经阿拉伯语、古兰经诵读、诵读规则（Tajweed）以及深入了解伊斯兰知识的学生提供学习机会。"
              >
                We provide learning opportunities for students interested in
                Quranic Arabic, Quran recitation, Tajweed, and developing a
                deeper understanding of Islamic learning.
              </p>

              <div class="development-programmes-list">
                <div class="development-list-item">
                  <span>01</span>
                  <i class="fas fa-microphone-alt" aria-hidden="true"></i>

                  <h4
                    data-en="Quran Recitation"
                    data-ar="تلاوة القرآن الكريم"
                    data-zh="古兰经诵读"
                  >
                    Quran Recitation
                  </h4>
                </div>

                <div class="development-list-item">
                  <span>02</span>
                  <i class="fas fa-star-and-crescent" aria-hidden="true"></i>

                  <h4
                    data-en="Tajweed"
                    data-ar="التجويد"
                    data-zh="诵读规则（Tajweed）"
                  >
                    Tajweed
                  </h4>
                </div>

                <div class="development-list-item">
                  <span>03</span>
                  <i class="fas fa-language" aria-hidden="true"></i>

                  <h4
                    data-en="Arabic Foundations for Quran Learners"
                    data-ar="أساسيات اللغة العربية لمتعلمي القرآن"
                    data-zh="古兰经学习者的阿拉伯语基础"
                  >
                    Arabic Foundations for Quran Learners
                  </h4>
                </div>

                <div class="development-list-item">
                  <span>04</span>
                  <i class="fas fa-user-graduate" aria-hidden="true"></i>

                  <h4
                    data-en="Individualised Learning Support"
                    data-ar="دعم تعليمي فردي"
                    data-zh="个性化学习支持"
                  >
                    Individualised Learning Support
                  </h4>
                </div>
              </div>
            </div>
          </article>

           <article
            class="development-service-card professional-development-card"
          >
            <div class="development-card-content">
              <span
                class="development-eyebrow"
                data-en="PROFESSIONAL GROWTH"
                data-ar="النمو المهني"
                data-zh="职业成长"
              >
                PROFESSIONAL GROWTH
              </span>

              <h3
                data-en="Education & Professional Development"
                data-ar="التعليم والتطوير المهني"
                data-zh="教育与专业发展"
              >
                Education & Professional Development
              </h3>

              <p
                class="development-description"
                data-en="We aim to support educators and education professionals through practical training, professional development, and opportunities to strengthen their teaching and organisational skills."
                data-ar="نسعى إلى دعم المعلمين والمتخصصين في مجال التعليم من خلال التدريب العملي والتطوير المهني وفرص تعزيز مهارات التدريس والمهارات التنظيمية."
                data-zh="我们致力于通过实践培训、专业发展以及提升教学和组织能力的机会，支持教师和教育专业人士。"
              >
                We aim to support educators and education professionals through
                practical training, professional development, and opportunities
                to strengthen their teaching and organisational skills.
              </p>

              <div class="professional-programmes-grid">
                <div class="professional-programme-item">
                  <div class="professional-programme-icon" aria-hidden="true">
                    <i class="fas fa-chalkboard-teacher"></i>
                  </div>

                  <h4
                    data-en="Teacher Training & Professional Development"
                    data-ar="تدريب المعلمين والتطوير المهني"
                    data-zh="教师培训与专业发展"
                  >
                    Teacher Training & Professional Development
                  </h4>
                </div>

                <div class="professional-programme-item">
                  <div class="professional-programme-icon" aria-hidden="true">
                    <i class="fas fa-book-reader"></i>
                  </div>

                  <h4
                    data-en="Teaching Methodology Workshops"
                    data-ar="ورش عمل منهجيات التدريس"
                    data-zh="教学方法工作坊"
                  >
                    Teaching Methodology Workshops
                  </h4>
                </div>

                <div class="professional-programme-item">
                  <div class="professional-programme-icon" aria-hidden="true">
                    <i class="fas fa-laptop"></i>
                  </div>

                  <h4
                    data-en="Digital Skills for Educators"
                    data-ar="المهارات الرقمية للمعلمين"
                    data-zh="教育工作者的数字技能"
                  >
                    Digital Skills for Educators
                  </h4>
                </div>

                <div class="professional-programme-item">
                  <div class="professional-programme-icon" aria-hidden="true">
                    <i class="fas fa-microchip"></i>
                  </div>

                  <h4
                    data-en="Educational Technology Integration"
                    data-ar="دمج التكنولوجيا في التعليم"
                    data-zh="教育技术融合"
                  >
                    Educational Technology Integration
                  </h4>
                </div>

                <div class="professional-programme-item">
                  <div class="professional-programme-icon" aria-hidden="true">
                    <i class="fas fa-globe"></i>
                  </div>

                  <h4
                    data-en="Online Teaching & Freelancing Skills"
                    data-ar="مهارات التدريس عبر الإنترنت والعمل الحر"
                    data-zh="在线教学与自由职业技能"
                  >
                    Online Teaching & Freelancing Skills
                  </h4>
                </div>

                <div class="professional-programme-item">
                  <div class="professional-programme-icon" aria-hidden="true">
                    <i class="fas fa-users"></i>
                  </div>

                  <h4
                    data-en="Training Programmes for Educational Teams"
                    data-ar="برامج تدريب الفرق التعليمية"
                    data-zh="教育团队培训课程"
                  >
                    Training Programmes for Educational Teams
                  </h4>
                </div>

                <div
                  class="professional-programme-item professional-programme-wide"
                >
                  <div class="professional-programme-icon" aria-hidden="true">
                    <i class="fas fa-building"></i>
                  </div>

                  <h4
                    data-en="Educational Consultancy & Institutional Support"
                    data-ar="الاستشارات التعليمية والدعم المؤسسي"
                    data-zh="教育咨询与机构支持"
                  >
                    Educational Consultancy & Institutional Support
                  </h4>
                </div>
              </div>
            </div>

            <div class="professional-development-visual">
              <img
                src="{{ Vite::asset('resources/images/education-3.png') }}"
                alt="Educators developing their teaching and professional skills"
                loading="lazy"
                decoding="async"
                width="800"
                height="950"
              />

              <div class="professional-visual-overlay" aria-hidden="true"></div>

              <div class="professional-visual-content">
                <span
                  data-en="02 / GROW TOGETHER"
                  data-ar="02 / نتطور معًا"
                  data-zh="02 / 共同成长"
                >
                  02 / GROW TOGETHER
                </span>

                <h3
                  data-en="Empowering Educators. Shaping Better Learning."
                  data-ar="تمكين المعلمين وصناعة تجربة تعليمية أفضل."
                  data-zh="赋能教育工作者，塑造更好的学习体验。"
                >
                  Empowering Educators. Shaping Better Learning.
                </h3>

                <div class="professional-visual-mark" aria-hidden="true">
                  <i class="fas fa-lightbulb"></i>
                </div>
              </div>
            </div>
          </article>

           <div class="development-objective">
            <div class="objective-icon" aria-hidden="true">
              <i class="fas fa-seedling"></i>
            </div>

            <div class="objective-content">
              <span
                data-en="OUR OBJECTIVE"
                data-ar="هدفنا"
                data-zh="我们的目标"
              >
                OUR OBJECTIVE
              </span>

              <p
                data-en="Our objective is to help educators strengthen their professional practice, develop relevant skills, and respond effectively to the evolving needs of modern education."
                data-ar="هدفنا هو مساعدة المعلمين على تعزيز ممارساتهم المهنية وتطوير مهاراتهم والاستجابة بفاعلية للاحتياجات المتغيرة للتعليم الحديث."
                data-zh="我们的目标是帮助教育工作者提升专业实践能力、发展相关技能，并有效应对现代教育不断变化的需求。"
              >
                Our objective is to help educators strengthen their professional
                practice, develop relevant skills, and respond effectively to
                the evolving needs of modern education.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section class="about-audience-section" id="whoWeServe">
        <div class="container">
           <div class="audience-header">
            <div>
              <span
                class="about-section-label"
                data-en="06 | WHO WE SERVE"
                data-ar="06 | من نخدم"
                data-zh="06 | 我们的服务对象"
              >
                06 | WHO WE SERVE
              </span>

              <h2
                data-en="Connecting With Learners and Institutions."
                data-ar="التواصل مع المتعلمين والمؤسسات."
                data-zh="连接学习者与教育机构。"
              >
                Connecting With Learners and Institutions.
              </h2>
            </div>

            <p
              data-en="EduMentra welcomes individuals and organisations with diverse learning goals, backgrounds, and ambitions. We aim to create meaningful educational experiences that connect people through language, knowledge, and cultural understanding."
              data-ar="ترحب EduMentra بالأفراد والمؤسسات من مختلف الخلفيات والأهداف والطموحات التعليمية. ونسعى إلى تقديم تجارب تعليمية هادفة تجمع الناس من خلال اللغة والمعرفة والتفاهم الثقافي."
              data-zh="EduMentra 欢迎拥有不同学习目标、背景和抱负的个人与机构。我们致力于通过语言、知识和文化理解，创造有意义的教育体验，连接不同的人群。"
            >
              EduMentra welcomes individuals and organisations with diverse
              learning goals, backgrounds, and ambitions. We aim to create
              meaningful educational experiences that connect people through
              language, knowledge, and cultural understanding.
            </p>
          </div>

           <div class="audience-grid">
            <article class="audience-card audience-card-main">
              <div class="audience-card-image">
                <img
                  src="{{ Vite::asset('resources/images/education-5.png') }}"
                  alt="International students learning Arabic at EduMentra"
                  loading="lazy"
                  decoding="async"
                  width="800"
                  height="950"
                />

                <span class="audience-card-number" aria-hidden="true">01</span>
              </div>

              <div class="audience-card-content">
                <div class="audience-card-icon" aria-hidden="true">
                  <i class="fas fa-globe"></i>
                </div>

                <h3
                  data-en="International Learners"
                  data-ar="المتعلمون الدوليون"
                  data-zh="国际学习者"
                >
                  International Learners
                </h3>

                <p
                  data-en="People interested in learning Arabic and discovering Egyptian culture, whether they live in Egypt or choose to study online from abroad."
                  data-ar="الأشخاص المهتمون بتعلم اللغة العربية واكتشاف الثقافة المصرية، سواء كانوا يقيمون في مصر أو يختارون الدراسة عبر الإنترنت من الخارج."
                  data-zh="希望学习阿拉伯语并了解埃及文化的人士，无论他们居住在埃及，还是选择从海外在线学习。"
                >
                  People interested in learning Arabic and discovering Egyptian
                  culture, whether they live in Egypt or choose to study online
                  from abroad.
                </p>
              </div>
            </article>

            <article class="audience-card">
              <div class="audience-card-top">
                <span class="audience-card-number" aria-hidden="true">02</span>

                <div class="audience-card-icon" aria-hidden="true">
                  <i class="fas fa-language"></i>
                </div>
              </div>

              <h3
                data-en="Non-Native Arabic Speakers"
                data-ar="غير الناطقين باللغة العربية"
                data-zh="非阿拉伯语母语者"
              >
                Non-Native Arabic Speakers
              </h3>

              <p
                data-en="Learners in Egypt and around the world who want to build their Arabic language skills for everyday communication, education, or personal growth."
                data-ar="المتعلمون في مصر ومختلف أنحاء العالم والراغبون في تطوير مهاراتهم في اللغة العربية للتواصل اليومي أو التعليم أو النمو الشخصي."
                data-zh="希望提升阿拉伯语能力，以满足日常交流、教育或个人成长需求的埃及及世界各地学习者。"
              >
                Learners in Egypt and around the world who want to build their
                Arabic language skills for everyday communication, education, or
                personal growth.
              </p>
            </article>

            <article class="audience-card">
              <div class="audience-card-top">
                <span class="audience-card-number" aria-hidden="true">03</span>

                <div class="audience-card-icon" aria-hidden="true">
                  <i class="fas fa-users"></i>
                </div>
              </div>

              <h3
                data-en="Children, Teens & Adults"
                data-ar="الأطفال والمراهقون والبالغون"
                data-zh="儿童、青少年与成人"
              >
                Children, Teens & Adults
              </h3>

              <p
                data-en="Learners of different ages pursuing academic, personal, or professional goals through learning experiences suited to their needs and stages of development."
                data-ar="المتعلمون من مختلف الأعمار الذين يسعون إلى تحقيق أهداف أكاديمية أو شخصية أو مهنية من خلال تجارب تعليمية تناسب احتياجاتهم ومراحلهم العمرية."
                data-zh="不同年龄段的学习者，通过符合自身需求和发展阶段的学习体验，实现学术、个人或职业目标。"
              >
                Learners of different ages pursuing academic, personal, or
                professional goals through learning experiences suited to their
                needs and stages of development.
              </p>
            </article>

            <article class="audience-card">
              <div class="audience-card-top">
                <span class="audience-card-number" aria-hidden="true">04</span>

                <div class="audience-card-icon" aria-hidden="true">
                  <i class="fas fa-book-open"></i>
                </div>
              </div>

              <h3
                data-en="Quran & Tajweed Learners"
                data-ar="متعلمو القرآن والتجويد"
                data-zh="古兰经与诵读规则学习者"
              >
                Quran & Tajweed Learners
              </h3>

              <p
                data-en="Students interested in Quran recitation, Tajweed, and developing their understanding of Quranic Arabic through guided learning."
                data-ar="الطلاب المهتمون بتلاوة القرآن الكريم والتجويد وتطوير فهمهم للغة العربية القرآنية من خلال التعلم الموجه."
                data-zh="希望通过指导式学习掌握古兰经诵读、诵读规则并加深对古兰经阿拉伯语理解的学生。"
              >
                Students interested in Quran recitation, Tajweed, and developing
                their understanding of Quranic Arabic through guided learning.
              </p>
            </article>

            <article class="audience-card">
              <div class="audience-card-top">
                <span class="audience-card-number" aria-hidden="true">05</span>

                <div class="audience-card-icon" aria-hidden="true">
                  <i class="fas fa-chalkboard-teacher"></i>
                </div>
              </div>

              <h3
                data-en="Teachers & Education Professionals"
                data-ar="المعلمون والمتخصصون في التعليم"
                data-zh="教师与教育专业人士"
              >
                Teachers & Education Professionals
              </h3>

              <p
                data-en="Educators seeking professional development, practical training, and opportunities to strengthen their teaching and digital skills."
                data-ar="المعلمون الساعون إلى التطوير المهني والتدريب العملي وفرص تعزيز مهاراتهم في التدريس والتكنولوجيا."
                data-zh="希望通过专业发展、实践培训以及提升教学和数字技能的机会来增强自身能力的教育工作者。"
              >
                Educators seeking professional development, practical training,
                and opportunities to strengthen their teaching and digital
                skills.
              </p>
            </article>

            <article class="audience-card">
              <div class="audience-card-top">
                <span class="audience-card-number" aria-hidden="true">06</span>

                <div class="audience-card-icon" aria-hidden="true">
                  <i class="fas fa-university"></i>
                </div>
              </div>

              <h3
                data-en="Educational Institutions"
                data-ar="المؤسسات التعليمية"
                data-zh="教育机构"
              >
                Educational Institutions
              </h3>

              <p
                data-en="Schools, universities, and educational institutions interested in language programmes, professional training, and potential educational collaborations."
                data-ar="المدارس والجامعات والمؤسسات التعليمية المهتمة بالبرامج اللغوية والتدريب المهني وفرص التعاون التعليمي."
                data-zh="对语言课程、专业培训以及潜在教育合作感兴趣的学校、大学和教育机构。"
              >
                Schools, universities, and educational institutions interested
                in language programmes, professional training, and potential
                educational collaborations.
              </p>
            </article>

            <article class="audience-card">
              <div class="audience-card-top">
                <span class="audience-card-number" aria-hidden="true">07</span>

                <div class="audience-card-icon" aria-hidden="true">
                  <i class="fas fa-building"></i>
                </div>
              </div>

              <h3
                data-en="Training & Corporate Organisations"
                data-ar="مراكز التدريب والمؤسسات والشركات"
                data-zh="培训机构与企业组织"
              >
                Training & Corporate Organisations
              </h3>

              <p
                data-en="Training centres and businesses interested in tailored language learning, staff development, and professional training solutions."
                data-ar="مراكز التدريب والشركات المهتمة بحلول مخصصة لتعلم اللغات وتطوير الموظفين والتدريب المهني."
                data-zh="希望获得定制化语言学习、员工发展和专业培训解决方案的培训中心与企业。"
              >
                Training centres and businesses interested in tailored language
                learning, staff development, and professional training
                solutions.
              </p>
            </article>

            <article class="audience-card">
              <div class="audience-card-top">
                <span class="audience-card-number" aria-hidden="true">08</span>

                <div class="audience-card-icon" aria-hidden="true">
                  <i class="fas fa-handshake"></i>
                </div>
              </div>

              <h3
                data-en="Cultural & International Communities"
                data-ar="المجتمعات الثقافية والدولية"
                data-zh="文化与国际社区"
              >
                Cultural & International Communities
              </h3>

              <p
                data-en="Cultural organisations and international communities interested in educational initiatives, language learning, and cross-cultural exchange."
                data-ar="المنظمات الثقافية والمجتمعات الدولية المهتمة بالمبادرات التعليمية وتعلم اللغات والتبادل بين الثقافات."
                data-zh="对教育倡议、语言学习以及跨文化交流感兴趣的文化组织和国际社区。"
              >
                Cultural organisations and international communities interested
                in educational initiatives, language learning, and
                cross-cultural exchange.
              </p>
            </article>
          </div>

           <div class="partnership-section" id="partnerships">
            <div class="partnership-main">
              <div class="partnership-content">
                <span
                  class="partnership-label"
                  data-en="PARTNERSHIPS & COLLABORATION"
                  data-ar="الشراكات والتعاون"
                  data-zh="合作伙伴关系"
                >
                  PARTNERSHIPS & COLLABORATION
                </span>

                <h2
                  data-en="Better Together. Stronger Through Collaboration."
                  data-ar="معًا نحقق الأفضل. وبالتعاون نصنع تأثيرًا أقوى."
                  data-zh="携手共进，通过合作创造更大影响。"
                >
                  Better Together. Stronger Through Collaboration.
                </h2>

                <p
                  data-en="We believe that meaningful educational opportunities can grow through collaboration. EduMentra welcomes enquiries from schools and universities, educational and training centres, embassies and cultural organisations, international communities, NGOs and development organisations, corporate learning departments, and educational consultants interested in exploring potential areas of cooperation."
                  data-ar="نؤمن بأن الفرص التعليمية الهادفة يمكن أن تتطور من خلال التعاون. وترحب EduMentra باستفسارات المدارس والجامعات والمراكز التعليمية والتدريبية والسفارات والمنظمات الثقافية والمجتمعات الدولية والمنظمات غير الحكومية ومؤسسات التنمية وأقسام التعلم بالشركات والاستشاريين التعليميين المهتمين باستكشاف فرص التعاون."
                  data-zh="我们相信，有意义的教育机会能够通过合作不断拓展。EduMentra 欢迎学校、大学、教育培训中心、大使馆、文化组织、国际社区、非政府组织、发展机构、企业学习部门以及有意探索合作机会的教育顾问与我们联系。"
                >
                  We believe that meaningful educational opportunities can grow
                  through collaboration. EduMentra welcomes enquiries from
                  schools and universities, educational and training centres,
                  embassies and cultural organisations, international
                  communities, NGOs and development organisations, corporate
                  learning departments, and educational consultants interested
                  in exploring potential areas of cooperation.
                </p>

                <a href="{{ route('frontend.contact') }}" class="partnership-contact-btn">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                  <span
    data-en="Contact Us"
    data-ar="تواصل معنا"
    data-zh="联系我们">
    Contact Us
</span>

                  <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
              </div>

              <div class="partnership-visual" aria-hidden="true">
                <div class="partnership-visual-circle circle-one"></div>
                <div class="partnership-visual-circle circle-two"></div>

                <div class="partnership-center-icon">
                  <i class="fas fa-handshake"></i>
                </div>

                <div class="partnership-floating-icon floating-one">
                  <i class="fas fa-graduation-cap"></i>
                </div>

                <div class="partnership-floating-icon floating-two">
                  <i class="fas fa-globe"></i>
                </div>

                <div class="partnership-floating-icon floating-three">
                  <i class="fas fa-users"></i>
                </div>

                <div class="partnership-floating-icon floating-four">
                  <i class="fas fa-lightbulb"></i>
                </div>

                <span
                  class="partnership-visual-caption"
                  data-en="CONNECT · COLLABORATE · GROW"
                  data-ar="تواصل · تعاون · نمو"
                  data-zh="连接 · 合作 · 成长"
                >
                  CONNECT · COLLABORATE · GROW
                </span>
              </div>
            </div>

             <div class="collaboration-areas">
              <div class="collaboration-heading">
                <span
                  data-en="POTENTIAL AREAS OF COLLABORATION"
                  data-ar="مجالات التعاون المحتملة"
                  data-zh="潜在合作领域"
                >
                  POTENTIAL AREAS OF COLLABORATION
                </span>

                <h3
                  data-en="Turning Shared Ideas Into Meaningful Opportunities."
                  data-ar="نحوّل الأفكار المشتركة إلى فرص ذات قيمة."
                  data-zh="将共同理念转化为有意义的机会。"
                >
                  Turning Shared Ideas Into Meaningful Opportunities.
                </h3>
              </div>

              <div class="collaboration-grid">
                <article class="collaboration-item">
                  <i class="fas fa-language" aria-hidden="true"></i>

                  <h4
                    data-en="Language Programmes"
                    data-ar="البرامج اللغوية"
                    data-zh="语言课程"
                  >
                    Language Programmes
                  </h4>
                </article>

                <article class="collaboration-item">
                  <i class="fas fa-chalkboard-teacher" aria-hidden="true"></i>

                  <h4
                    data-en="Teacher Development"
                    data-ar="تطوير المعلمين"
                    data-zh="教师发展"
                  >
                    Teacher Development
                  </h4>
                </article>

                <article class="collaboration-item">
                  <i class="fas fa-cogs" aria-hidden="true"></i>

                  <h4
                    data-en="Customised Training"
                    data-ar="التدريب المخصص"
                    data-zh="定制培训"
                  >
                    Customised Training
                  </h4>
                </article>

                <article class="collaboration-item">
                  <i class="fas fa-globe-africa" aria-hidden="true"></i>

                  <h4
                    data-en="Cultural Exchange"
                    data-ar="التبادل الثقافي"
                    data-zh="文化交流"
                  >
                    Cultural Exchange
                  </h4>
                </article>

                <article class="collaboration-item">
                  <i class="fas fa-calendar-check" aria-hidden="true"></i>

                  <h4
                    data-en="Educational Events"
                    data-ar="الفعاليات التعليمية"
                    data-zh="教育活动"
                  >
                    Educational Events
                  </h4>
                </article>

                <article class="collaboration-item">
                  <i class="fas fa-university" aria-hidden="true"></i>

                  <h4
                    data-en="Institutional Learning Solutions"
                    data-ar="الحلول التعليمية للمؤسسات"
                    data-zh="机构学习解决方案"
                  >
                    Institutional Learning Solutions
                  </h4>
                </article>
              </div>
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
