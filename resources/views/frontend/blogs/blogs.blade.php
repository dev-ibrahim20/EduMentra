<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>blogs | EduMentra</title>

    <meta name="description" content="Learn Modern Standard Arabic from the basics. Explore MSA grammar, reading, writing, and pronunciation, and discover online and in-person learning options at EduMentra Academy.">

    <meta name="keywords" content="learn modern standard Arabic, Modern Standard Arabic course, MSA Arabic lessons, study standard Arabic, Arabic grammar for beginners, Arabic reading and writing">

    <meta name="robots" content="index, follow">

    <meta property="og:type" content="article">
    <meta property="og:title" content="Learn Modern Standard Arabic: A Complete Guide for Beginners">
    <meta property="og:description" content="Learn Modern Standard Arabic from the basics. Explore MSA grammar, reading, writing, and pronunciation.">
    <meta property="og:locale" content="en_US">
    <meta property="og:image" content="{{ Vite::asset('resources/images/about-2.jpg') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Learn Modern Standard Arabic: A Complete Guide for Beginners">
    <meta name="twitter:description" content="A complete beginner's guide to Modern Standard Arabic, including grammar, reading, writing, and pronunciation.">
    <meta name="twitter:image" content="{{ Vite::asset('resources/images/about-2.jpg') }}">

    @include('frontend.partials.assets')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

  </head>

  <body>


@include('frontend.partials.Navbar')
  <main>


<section class="blog-hero">

    <div class="blog-hero-overlay"></div>

    <div class="blog-hero-pattern"></div>

    <div class="container">

        <div class="blog-hero-content">

            <div class="blog-breadcrumb">
                <a href="{{ route('home') }}"
                   data-en="Home"
                   data-ar="الرئيسية"
                   data-zh="首页">
                    Home
                </a>

                <i class="fas fa-chevron-right"></i>

                <span data-en="Our Blog"
                      data-ar="المدونة"
                      data-zh="我们的博客">
                    Our Blog
                </span>
            </div>

            <div class="blog-hero-eyebrow">
                <span></span>
                <p data-en="INSIGHTS • STORIES • INSPIRATION"
                   data-ar="أفكار • قصص • إلهام"
                   data-zh="见解 • 故事 • 灵感">
                    INSIGHTS • STORIES • INSPIRATION
                </p>
            </div>

            <h1 data-en="Ideas That Inspire.<br><span>Knowledge That Connects.</span>"
                data-ar="أفكار تلهم.<br><span>ومعرفة تربط بيننا.</span>"
                data-zh="让灵感启迪思想。<br><span>让知识连接彼此。</span>">
                Ideas That Inspire.
                <br>
                <span>Knowledge That Connects.</span>
            </h1>

            <p class="blog-hero-description"
               data-en="Explore insights, practical tips, and inspiring stories about Arabic language learning, culture, education, and personal growth."
               data-ar="اكتشف أفكارًا ونصائح عملية وقصصًا ملهمة حول تعلم اللغة العربية والثقافة والتعليم والتطور الشخصي."
               data-zh="探索有关阿拉伯语学习、文化、教育与个人成长的见解、实用建议和励志故事。">
                Explore insights, practical tips, and inspiring stories about Arabic language learning, culture, education, and personal growth.
            </p>

            <div class="blog-hero-actions">

                <a href="#blog-posts" class="blog-primary-btn">
                    <span data-en="Explore Articles"
                          data-ar="استكشف المقالات"
                          data-zh="浏览文章">
                        Explore Articles
                    </span>

                    <i class="fas fa-arrow-right"></i>
                </a>

                <div class="blog-hero-note">
                    <i class="fas fa-book-open"></i>
                    <span data-en="Learn something new today"
                          data-ar="تعلم شيئًا جديدًا اليوم"
                          data-zh="今天学习一些新知识">
                        Learn something new today
                    </span>
                </div>

            </div>

        </div>

        <div class="blog-hero-bottom">

            <span data-en="A SPACE FOR LEARNING & DISCOVERY"
                  data-ar="مساحة للتعلم والاكتشاف"
                  data-zh="一个学习与探索的空间">
                A SPACE FOR LEARNING & DISCOVERY
            </span>

            <div class="blog-hero-line"></div>

            <i class="fas fa-arrow-down"></i>

        </div>

    </div>

</section>


<section class="blog-section" id="blog-posts">
    <div class="container">

        <div class="blog-section-header">
            <div class="blog-section-heading">
                <div class="blog-eyebrow">
                    <span></span>
                    <p data-en="THE EDUMENTRA JOURNAL"
                       data-ar="مجلة إديو منترا"
                       data-zh="EDUMENTRA 博客">
                        THE EDUMENTRA JOURNAL
                    </p>
                </div>

                <h2 data-en="Explore Our Latest <span>Articles</span>"
                    data-ar="اكتشف أحدث <span>مقالاتنا</span>"
                    data-zh="探索我们的最新<span>文章</span>">
                    Explore Our Latest <span>Articles</span>
                </h2>

                <p data-en="Discover ideas, insights, and practical guidance to support your learning journey."
                   data-ar="اكتشف أفكارًا ورؤى ونصائح عملية لدعم رحلتك التعليمية."
                   data-zh="探索各种观点、见解和实用建议，为您的学习之旅提供支持。">
                    Discover ideas, insights, and practical guidance to support your learning journey.
                </p>
            </div>

            <div class="blog-section-count">
                <span data-en="OUR KNOWLEDGE HUB"
                      data-ar="مصدر المعرفة"
                      data-zh="我们的知识中心">OUR KNOWLEDGE HUB</span>
                <i class="fas fa-book-open"></i>
            </div>
        </div>

        <div class="blog-grid" id="blogGrid">
            @forelse ($blogs as $blog)
                @php
                    $nameEnglish = $blog->name_en ?? $blog->name;
                    $nameArabic = $blog->name_ar ?? $blog->name;
                    $nameChinese = $blog->name_zh ?? $blog->name_ar ?? $blog->name;
                    $descriptionEnglish = $blog->short_description_en ?? $blog->short_description;
                    $descriptionArabic = $blog->short_description_ar ?? $blog->short_description;
                    $descriptionChinese = $blog->short_description_zh ?? $blog->short_description_ar ?? $blog->short_description;
                    $categoryEnglish = implode(' • ', array_filter([
                        $blog->tag_one_en ?? $blog->tag_one,
                        $blog->tag_two_en ?? $blog->tag_two,
                    ]));
                    $categoryArabic = implode(' • ', array_filter([
                        $blog->tag_one_ar ?? $blog->tag_one,
                        $blog->tag_two_ar ?? $blog->tag_two,
                    ]));
                    $categoryChinese = implode(' • ', array_filter([
                        $blog->tag_one_zh ?? $blog->tag_one_ar ?? $blog->tag_one,
                        $blog->tag_two_zh ?? $blog->tag_two_ar ?? $blog->tag_two,
                    ]));
                @endphp
                <article class="blog-card">
                    <a href="{{ route('frontend.blogs.show', $blog) }}" class="blog-card-image">
                        <img
                            src="{{ $blog->picture ? asset('storage/'.$blog->picture) : Vite::asset('resources/images/about-2.jpg') }}"
                            alt="{{ $nameEnglish }}"
                            loading="lazy"
                        >
                        @if ($categoryEnglish !== '' || $categoryArabic !== '' || $categoryChinese !== '')
                            <span
                                class="blog-category"
                                data-en="{{ $categoryEnglish }}"
                                data-ar="{{ $categoryArabic }}"
                                data-zh="{{ $categoryChinese }}"
                                data-text-only
                            >{{ $categoryEnglish }}</span>
                        @endif
                    </a>
                    <div class="blog-card-content">
                        <div class="blog-meta">
                            <span><i class="far fa-calendar"></i> {{ $blog->created_at?->format('M d, Y') }}</span>
                            @if ($blog->reading_time)
                                <span>
                                    <i class="far fa-clock"></i>
                                    <span
                                        data-en="{{ $blog->reading_time }} min read"
                                        data-ar="{{ $blog->reading_time }} دقائق للقراءة"
                                        data-zh="阅读时间：{{ $blog->reading_time }}分钟"
                                        data-text-only
                                    >{{ $blog->reading_time }} min read</span>
                                </span>
                            @endif
                        </div>
                        <h3>
                            <a
                                href="{{ route('frontend.blogs.show', $blog) }}"
                                data-en="{{ $nameEnglish }}"
                                data-ar="{{ $nameArabic }}"
                                data-zh="{{ $nameChinese }}"
                                data-text-only
                            >{{ $nameEnglish }}</a>
                        </h3>
                        <p class="blog-card-description" data-localized-group>
                            <span data-localized-copy="en">{{ $descriptionEnglish }}</span>
                            <span data-localized-copy="ar" hidden>{{ $descriptionArabic }}</span>
                            <span data-localized-copy="zh" hidden>{{ $descriptionChinese }}</span>
                        </p>
                        <a href="{{ route('frontend.blogs.show', $blog) }}" class="blog-read-more">
                            <i class="fas fa-arrow-left"></i>
                            <span data-en="Read Article"
                                  data-ar="اقرأ المقال"
                                  data-zh="阅读文章">Read Article</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div class="blog-empty-state" role="status">
                    <i class="fas fa-book-open" aria-hidden="true"></i>
                    <p data-en="There are no blogs available right now."
                       data-ar="لا توجد مدونات حاليًا."
                       data-zh="目前没有博客文章。">لا توجد مدونات حاليًا.</p>
                </div>
            @endforelse
        </div>

        @if ($blogs->isNotEmpty())
            <div class="blog-pagination">
                <button class="pagination-arrow"
                        id="blogPrev"
                        aria-label="Previous page"
                        disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>

                <div class="pagination-numbers" id="blogPaginationNumbers"></div>

                <button class="pagination-arrow"
                        id="blogNext"
                        aria-label="Next page">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        @endif

    </div>
</section>


  </main>

@include('frontend.partials.Footer')


    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  </body>
</html>
