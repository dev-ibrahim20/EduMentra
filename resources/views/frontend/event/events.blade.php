<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Arabic Language & Cultural Events | EduMentra</title>

<meta name="description"
      content="Explore Arabic language events and cultural activities with EduMentra. Practise everyday Arabic, discover Egyptian culture, and connect with fellow learners.">

<meta name="robots" content="index, follow">

<link rel="canonical"
      href="{{ url()->current() }}">

<meta property="og:type" content="website">
<meta property="og:title"
      content="Arabic Language & Cultural Events | EduMentra">
<meta property="og:description"
      content="Discover Arabic language events, conversation activities, and cultural experiences with EduMentra.">
<meta property="og:url"
      content="{{ url()->current() }}">
<meta property="og:image"
      content="{{ Vite::asset('resources/images/logo.png') }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title"
      content="Arabic Language & Cultural Events | EduMentra">
<meta name="twitter:description"
      content="Practise Arabic and explore Egyptian culture through engaging events and activities.">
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





<section class="courses-hero" id="eventsHero"
         aria-labelledby="eventsHeroTitle">

    <div class="events-hero-bg" aria-hidden="true"></div>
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

                <span aria-current="page"
                      data-en="Events"
                      data-ar="الفعاليات"
                      data-zh="活动">
                    Events
                </span>

            </nav>


             <div class="courses-hero-eyebrow">

                <span></span>

                <p data-en="LEARN · CONNECT · EXPERIENCE"
                   data-ar="تعلّم · تواصل · عِش التجربة"
                   data-zh="学习 · 交流 · 体验">
                    LEARN · CONNECT · EXPERIENCE
                </p>

            </div>


             <h1 id="eventsHeroTitle"
                data-en="Arabic Language &amp; <span>Cultural Events</span>"
                data-ar="فعاليات اللغة العربية <span>والثقافة</span>"
                data-zh="阿拉伯语与<span>文化活动</span>">

                Arabic Language &amp; <span>Cultural Events</span>

            </h1>


             <p class="courses-hero-description"
               data-en="Discover Arabic language events and cultural experiences with EduMentra. Practise everyday Arabic, explore Egyptian traditions, meet fellow learners, and enjoy interactive activities that take your learning beyond the classroom."
               data-ar="اكتشف فعاليات اللغة العربية والتجارب الثقافية مع EduMentra. مارس العربية في مواقف الحياة اليومية، وتعرّف على التقاليد المصرية، والتقِ بمتعلمين آخرين، واستمتع بأنشطة تفاعلية تجعل رحلتك التعليمية تتجاوز حدود الفصل الدراسي."
               data-zh="与 EduMentra 一起探索阿拉伯语活动和文化体验。练习日常阿拉伯语，了解埃及传统，结识其他学习者，并通过互动活动拓展课堂之外的学习体验。">

                Discover Arabic language events and cultural experiences with EduMentra. Practise everyday Arabic, explore Egyptian traditions, meet fellow learners, and enjoy interactive activities that take your learning beyond the classroom.

            </p>


             <a href="#upcomingEvents"
               class="courses-hero-btn">

                <span data-en="Explore Upcoming Events"
                      data-ar="استكشف الفعاليات القادمة"
                      data-zh="探索即将举行的活动">
                    Explore Upcoming Events
                </span>

                <i class="fas fa-arrow-down"
                   aria-hidden="true"></i>

            </a>

        </div>

    </div>


     <div class="courses-hero-bottom">

        <span>EDUMENTRA</span>

        <span class="courses-hero-bottom-line"></span>

        <span data-en="LANGUAGE · CULTURE · COMMUNITY"
              data-ar="اللغة · الثقافة · المجتمع"
              data-zh="语言 · 文化 · 社区">
            LANGUAGE · CULTURE · COMMUNITY
        </span>

    </div>

</section>


<section class="events-list-section" id="upcomingEvents">

    <div class="container">

        <div class="events-section-header">

            <div>
                <span class="events-section-label"
                      data-en="ARABIC LANGUAGE & CULTURAL ACTIVITIES"
                      data-ar="أنشطة اللغة العربية والثقافة">
                    ARABIC LANGUAGE & CULTURAL ACTIVITIES
                </span>

                <h2 data-en="Explore Our Arabic Events & Experiences."
                    data-ar="اكتشف فعالياتنا وتجاربنا العربية."
                    data-zh="探索我们的阿拉伯语活动与文化体验。">
                    Explore Our Arabic Events & Experiences.
                </h2>
            </div>

            <p data-en="Discover engaging Arabic language events and cultural activities designed to help you practise everyday Arabic, explore Egyptian traditions, connect with others, and experience learning beyond the classroom."
               data-ar="اكتشف فعاليات لغوية وأنشطة ثقافية تفاعلية تساعدك على ممارسة اللغة العربية في الحياة اليومية، والتعرف على التقاليد المصرية، والتواصل مع الآخرين، وخوض تجربة تعليمية تتجاوز حدود الفصول الدراسية."
               data-zh="参加丰富多彩的阿拉伯语活动与文化体验，在日常交流中练习阿拉伯语，探索埃及传统，结识新朋友，体验课堂之外的学习乐趣。">
                Discover engaging Arabic language events and cultural
                activities designed to help you practise everyday Arabic,
                explore Egyptian traditions, connect with others, and
                experience learning beyond the classroom.
            </p>

        </div>


        <div class="events-grid">

          @if ($events->isNotEmpty())
            @foreach ($events as $event)
              <article class="event-card">
                <div class="event-image">
                  @if ($event->picture)
                    <img src="{{ asset('storage/'.$event->picture) }}" alt="{{ $event->title }}" loading="lazy" decoding="async">
                  @else
                    <div class="event-card-empty-image" role="img" aria-label="لا توجد صورة لهذه الفعالية">
                      <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                    </div>
                  @endif
                  <span class="event-week">{{ $event->date?->format('d/m/Y') }}</span>
                  <span class="event-category" {{ $event->translationAttributes('location') }}>{{ $event->location }}</span>
                </div>
                <div class="event-content">
                  <div class="event-meta">
                    <span>
                      <i class="far fa-calendar" aria-hidden="true"></i>
                      <span>{{ $event->date?->format('d/m/Y') }}</span>
                    </span>
                    <span>
                      <i class="far fa-clock" aria-hidden="true"></i>
                      <span>{{ $event->event_time }}</span>
                    </span>
                  </div>
                  <h3 {{ $event->translationAttributes('title') }}>{{ $event->title }}</h3>
                  <p {{ $event->translationAttributes('description') }}>{{ $event->description }}</p>
                  <div class="event-location">
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                    <span {{ $event->translationAttributes('location') }}>{{ $event->location }}</span>
                  </div>
                  <a href="{{ route('frontend.event-details', ['event' => $event->slug]) }}" class="event-card-btn">
                    <span data-ar="عرض التفاصيل" data-en="View details" data-zh="查看详情">عرض التفاصيل</span>
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                  </a>
                </div>
              </article>
            @endforeach
          @endif
          @if ($events->isEmpty())
            @include('frontend.partials.empty-state', [
                'icon' => 'far fa-calendar-alt',
                'title' => ['en' => 'No events are available at the moment.', 'ar' => 'لا يوجد فعاليات حاليًا.', 'zh' => '目前暂无活动。'],
                'text' => ['en' => 'We are planning new events and cultural activities. Contact our team and we will let you know as soon as the next event is announced.', 'ar' => 'نعمل حاليًا على التخطيط لفعاليات وأنشطة ثقافية جديدة. تواصل مع فريقنا وسنبلغك فور الإعلان عن الفعالية القادمة.', 'zh' => '我们正在策划新的活动和文化项目。请联系我们的团队，下一场活动公布时我们会第一时间通知您。'],
                'actions' => [
                    ['url' => route('frontend.contact'), 'icon' => 'fas fa-paper-plane', 'label' => ['en' => 'Contact Us', 'ar' => 'تواصل معنا', 'zh' => '联系我们']],
                    ['url' => route('frontend.courses'), 'icon' => 'fas fa-book-open', 'label' => ['en' => 'Browse Courses', 'ar' => 'تصفح الكورسات', 'zh' => '浏览课程'], 'variant' => 'secondary'],
                ],
            ])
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
