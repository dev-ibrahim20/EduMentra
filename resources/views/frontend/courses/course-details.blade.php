<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">



<title>{{ $course->displayName() }} | {{ $course->course_instructor }} | EduMentra</title>

<meta name="description"
      content="{{ \Illuminate\Support\Str::limit($course->second_description, 160) }}">

<meta name="robots" content="index, follow">

<link rel="canonical"
      href="{{ route('frontend.course.show', ['course' => $course->id]) }}">


<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="EduMentra">

<meta property="og:title"
      content="{{ $course->displayName() }} | {{ $course->course_instructor }} | EduMentra">

<meta property="og:description"
      content="{{ \Illuminate\Support\Str::limit($course->second_description, 160) }}">

<meta property="og:url"
      content="{{ route('frontend.course.show', ['course' => $course->id]) }}">

<meta property="og:image"
      content="{{ $course->pictureUrl() ?? asset('images/logo.png') }}">

<meta property="og:image:alt"
      content="{{ $course->course_instructor }}">

<meta property="og:locale" content="en_US">


<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">

<meta name="twitter:title"
      content="{{ $course->displayName() }} | EduMentra">

<meta name="twitter:description"
      content="{{ \Illuminate\Support\Str::limit($course->second_description, 160) }}">

<meta name="twitter:image"
      content="{{ $course->pictureUrl() ?? Vite::asset('resources/images/program-1.jpg') }}">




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
  "@type": "Course",
  "name": "Egyptian Colloquial Arabic",
  "description": "An Egyptian Arabic language learning program for non-native speakers, focusing on everyday communication, listening, spoken interaction, and cultural awareness.",
  "url": "{{ url()->current() }}",
  "inLanguage": "en",
  "provider": {
    "@type": "EducationalOrganization",
    "name": "EduMentra Learning Centre",
    "url": "{{ url('/') }}"
  }
}
</script>


  </head>

  <body>

    @include('frontend.partials.Navbar')

  <main>



@php
$coursePicture = $course->pictureUrl()
    ?? Vite::asset('resources/images/program-1.jpg');
@endphp
<section class="course-details-section" id="courseDetails">

    <div class="container">

        <nav class="course-details-breadcrumb" aria-label="Breadcrumb">

            <a href="{{ route('home') }}" data-en="Home" data-ar="الرئيسية" data-zh="首页">Home</a>

            <i class="fas fa-chevron-right" aria-hidden="true"></i>

            <a href="{{ route('frontend.program.show', ['program' => $course->program->id]) }}" {{ $course->program->translationAttributes('name') }}>{{ $course->program->name }}</a>

            <i class="fas fa-chevron-right" aria-hidden="true"></i>

            <span aria-current="page" data-en="Course Details" data-ar="تفاصيل الدورة" data-zh="课程详情">Course Details</span>

        </nav>


        <div class="course-details-layout">

             <main class="course-details-main">

                 <div class="course-details-image">

                    <img src="{{ $coursePicture }}"
                         alt="{{ $course->displayName() }}"
                         width="900"
                         height="600"
                         fetchpriority="high"
                         decoding="async">

                    <span class="course-image-label" {{ $course->program->translationAttributes('tag') }}>{{ $course->program->tag }}</span>

                </div>


                 <div class="course-details-intro">

                    <div class="course-details-eyebrow">
                        <span></span>
                        <p {{ $course->program->translationAttributes('tag') }}>{{ $course->program->tag }}</p>
                    </div>

                    <h1 {{ $course->displayNameAttributes() }}>{{ $course->displayName() }}</h1>

                    <p class="course-details-short" {{ $course->program->translationAttributes('description') }}>{{ $course->program->description }}</p>

                </div>


                <div class="course-details-divider"></div>


                 <div class="course-description-block">

                    <div class="course-block-heading">
                        <span class="course-block-icon">
                            <i class="fas fa-book-open" aria-hidden="true"></i>
                        </span>

                        <h2 data-en="About This Course" data-ar="عن هذه الدورة" data-zh="关于本课程">About This Course</h2>
                    </div>

                    <p style="white-space: pre-line;" {{ $course->translationAttributes('second_description') }}>{{ $course->second_description }}</p>

                </div>


                @if(!empty($course->features))
                <div class="course-details-divider"></div>

                <div class="course-description-block">

                    <div class="course-block-heading">
                        <span class="course-block-icon">
                            <i class="fas fa-list-check" aria-hidden="true"></i>
                        </span>

                        <h2 data-en="What You Will Learn" data-ar="ماذا ستتعلم" data-zh="你将学到什么">What You Will Learn</h2>
                    </div>

                    <ul class="course-outcomes-list">
                        @foreach($course->translatedListItems('features') as $feature)
                        <li>
                            <i class="fas fa-check" aria-hidden="true"></i>
                            <span {{ \App\Models\ProgramDetail::translationDataAttributes($feature) }}>{{ $feature['en'] }}</span>
                        </li>
                        @endforeach
                    </ul>

                </div>
                @endif

                {{-- <section class="course-pricing-section" id="coursePricing"> --}}
{{--
    <div class="pricing-section-header">
        <span class="pricing-eyebrow"
              data-en="COURSE PRICING"
              data-ar="أسعار البرنامج"
              data-zh="课程价格">
            COURSE PRICING
        </span>

        <h2 data-en="Choose Your Learning Experience"
            data-ar="اختر تجربة التعلم المناسبة لك"
            data-zh="选择适合您的学习方式">
            Choose Your Learning Experience
        </h2>

        <p data-en="Select your preferred study format and explore the available course fees."
           data-ar="اختر نظام الدراسة المناسب لك وتعرّف على أسعار البرنامج المتاحة."
           data-zh="选择您喜欢的学习方式，查看课程费用。">
            Select your preferred study format and explore the available course fees.
        </p>
    </div>

    <div class="pricing-hours-note">
        <i class="far fa-clock"></i>
        <span data-en="25 Hours per Level"
              data-ar="25 ساعة لكل مستوى"
              data-zh="每个级别25小时">
            25 Hours per Level
        </span>
    </div>

    <div class="course-pricing-grid">

        <!-- GROUP CLASS -->
        <label class="course-pricing-card selected"
               data-plan="group">

            <input type="radio"
                   name="coursePricing"
                   value="group"
                   checked>

            <span class="pricing-card-top">
                <span class="pricing-plan-icon">
                    <i class="fas fa-users"></i>
                </span>

                <span class="pricing-discount">10% OFF</span>
            </span>

            <h3 data-en="Group Class"
                data-ar="مجموعة دراسية"
                data-zh="小组课程">
                Group Class
            </h3>

            <p data-en="Learn with up to 6 students."
               data-ar="تعلّم مع مجموعة تصل إلى 6 طلاب."
               data-zh="最多6名学生一起学习。">
                Learn with up to 6 students.
            </p>

            <div class="pricing-price">
                <strong>$162</strong>
                <del>$180</del>
            </div>

            <div class="pricing-details">
                <span>25 Hours</span>
                <span>$6.48 / Hour</span>
            </div>

            <span class="pricing-saving">
                You save $18
            </span>

            <span class="pricing-select-label">
                <i class="fas fa-check-circle"></i>
                <span data-en="Selected"
                      data-ar="تم الاختيار"
                      data-zh="已选择">
                    Selected
                </span>
            </span>

        </label>


        <!-- SEMI PRIVATE -->
        <label class="course-pricing-card"
               data-plan="semi">

            <input type="radio"
                   name="coursePricing"
                   value="semi">

            <span class="pricing-card-top">
                <span class="pricing-plan-icon">
                    <i class="fas fa-user-friends"></i>
                </span>

                <span class="pricing-discount">10% OFF</span>
            </span>

            <h3 data-en="Semi-Private"
                data-ar="مجموعة صغيرة"
                data-zh="双人课程">
                Semi-Private
            </h3>

            <p data-en="Personal attention with 2 students."
               data-ar="اهتمام أكبر مع طالبين فقط."
               data-zh="两名学生的小班学习。">
                Personal attention with 2 students.
            </p>

            <div class="pricing-price">
                <strong>$216</strong>
                <del>$240</del>
            </div>

            <div class="pricing-details">
                <span>25 Hours</span>
                <span>$8.64 / Hour</span>
            </div>

            <span class="pricing-saving">
                You save $24
            </span>

            <span class="pricing-select-label">
                <i class="fas fa-check-circle"></i>
                <span data-en="Select Plan"
                      data-ar="اختر هذا النظام"
                      data-zh="选择此方案">
                    Select Plan
                </span>
            </span>

        </label>


        <!-- PRIVATE -->
        <label class="course-pricing-card"
               data-plan="private">

            <input type="radio"
                   name="coursePricing"
                   value="private">

            <span class="pricing-card-top">
                <span class="pricing-plan-icon">
                    <i class="fas fa-user"></i>
                </span>

                <span class="pricing-discount">10% OFF</span>
            </span>

            <h3 data-en="Private Class"
                data-ar="دراسة فردية"
                data-zh="一对一课程">
                Private Class
            </h3>

            <p data-en="One-to-one personalized learning."
               data-ar="تعلم فردي مصمم وفق احتياجاتك."
               data-zh="个性化一对一学习。">
                One-to-one personalized learning.
            </p>

            <div class="pricing-price">
                <strong>$270</strong>
                <del>$300</del>
            </div>

            <div class="pricing-details">
                <span>25 Hours</span>
                <span>$10.80 / Hour</span>
            </div>

            <span class="pricing-saving">
                You save $30
            </span>

            <span class="pricing-select-label">
                <i class="fas fa-check-circle"></i>
                <span data-en="Select Plan"
                      data-ar="اختر هذا النظام"
                      data-zh="选择此方案">
                    Select Plan
                </span>
            </span>

        </label>
        <label class="course-pricing-card"
               data-plan="perHour">

            <input type="radio"
                   name="coursePricing"
                   value="perHour">

            <span class="pricing-card-top">
                <span class="pricing-plan-icon">
                   <i class="far fa-clock"></i>
                </span>

                <span class="pricing-discount">10% OFF</span>
            </span>

            <h3 data-en="Pay-Per-Hour"
                data-ar="الدراسة بالساعة"
                data-zh="按小时灵活学习">
                Pay-Per-Hour
            </h3>

             <p data-en=" Pay only for the hours you book."
               data-ar="ادفع فقط مقابل الساعات التي تحجزها."
               data-zh="喜欢灵活的学习时间？只需支付预订的课时费用。">
                Pay only for the hours you book.
            </p>

            <div class="pricing-price">
                <strong>$11</strong>
                <del>$13</del>
            </div>

            <div class="pricing-details">
                <span> / Hour</span>
                 <span>$11 / Hour</span>
            </div>

            <span class="pricing-saving">
                You save $2
            </span>

            <span class="pricing-select-label">
                <i class="fas fa-check-circle"></i>
                <span data-en="Select Plan"
                      data-ar="اختر هذا النظام"
                      data-zh="选择此方案">
                    Select Plan
                </span>
            </span>

        </label>

    </div> --}}





    <!-- SELECTED PRICE SUMMARY -->
    {{-- <div class="pricing-summary">

        <div>
            <span data-en="YOUR SELECTED PLAN"
                  data-ar="نظام الدراسة المختار"
                  data-zh="您选择的方案">
                YOUR SELECTED PLAN
            </span>

            <h3 id="selectedPlanName">Group Class</h3>

            <p id="selectedPlanHours">25 Hours per Level</p>
        </div>

        <div class="pricing-summary-price">
            <span data-en="Course Fee"
                  data-ar="رسوم البرنامج"
                  data-zh="课程费用">
                Course Fee
            </span>

            <strong id="selectedPlanPrice">$162</strong>
        </div>

        <button type="button"
                class="course-book-btn"
                id="bookSelectedPlan">

            <span data-en="Book This Plan"
                  data-ar="احجز هذا النظام"
                  data-zh="预订此方案">
                Book This Plan
            </span>

            <i class="fas fa-arrow-right"></i>

        </button>

    </div>

    <p class="pricing-disclaimer"
       data-en="All prices are in USD. Prices shown are after the applicable discount."
       data-ar="جميع الأسعار بالدولار الأمريكي، والأسعار المعروضة بعد تطبيق الخصم."
       data-zh="所有价格均以美元计价，显示价格已扣除相应折扣。">
        All prices are in USD. Prices shown are after the applicable discount.
    </p> --}}

{{-- </section> --}}

<section class="course-pricing-section course-offers-section" id="courseOffers" aria-labelledby="courseOffersTitle">
    <div class="pricing-section-header">
        <span class="pricing-eyebrow"
              data-en="AVAILABLE OFFERS"
              data-ar="العروض المتاحة"
              data-zh="可用优惠">
            AVAILABLE OFFERS
        </span>

        <h2 id="courseOffersTitle"
            data-en="Offers for This Course"
            data-ar="عروض هذا الكورس"
            data-zh="本课程优惠">
            Offers for This Course
        </h2>

        <p data-en="Explore the offers currently linked to this course."
           data-ar="تعرّف على العروض المرتبطة بهذا الكورس حاليًا."
           data-zh="查看当前关联到本课程的优惠。">
            Explore the offers currently linked to this course.
        </p>
    </div>

    @if ($course->offers->isEmpty())
        <p class="course-offers-empty" role="status"
           data-en="No offers are currently available for this course."
           data-ar="لا توجد عروض متاحة لهذا الكورس حاليًا."
           data-zh="此课程目前暂无优惠。">
            No offers are currently available for this course.
        </p>
    @else
        <div class="course-pricing-grid course-offers-grid">
            @foreach ($course->offers as $offer)
                @php
        $discountPercentage = number_format($offer->discountPercentage(), 2);
        $hourlyPrice = $offer->hourlyPriceFor($course);
        $courseHours = rtrim(rtrim(number_format((float) $course->programming_duration, 2, '.', ''), '0'), '.');
        $durationLabel = $courseHours === '1' ? 'hour' : 'hours';
        $savings = number_format($offer->savingsFor($course), 2);
        $hourlySavings = number_format((float) $offer->price - (float) $offer->price_after_discount, 2);
                @endphp

                <button type="button"
                        class="course-offer-card"
                        data-offer-id="{{ $offer->id }}"
                        data-offer-price="{{ number_format((float) $offer->price_after_discount, 2, '.', ',') }}"
                        data-offer-hourly="{{ $offer->isHourly() ? 'true' : 'false' }}"
                        data-duration-en="{{ $courseHours }} {{ $durationLabel }}"
                        data-duration-ar="{{ $course->durationLabel() }}"
                        data-duration-zh="{{ $courseHours }} 小时"
                        aria-pressed="false">
                    <div class="pricing-card-top">
                        <span class="pricing-plan-icon" aria-hidden="true">
                            <i class="fas {{ $offer->isHourly() ? 'fa-clock' : 'fa-tag' }}"></i>
                        </span>

                        @unless ($offer->isHourly())
                            <span class="pricing-discount"
                                  data-en="{{ $discountPercentage }}% OFF"
                                  data-ar="خصم {{ $discountPercentage }}%"
                                  data-zh="优惠 {{ $discountPercentage }}%">
                                {{ $discountPercentage }}% OFF
                            </span>
                        @endunless
                    </div>

                    <h3 {{ $offer->translationAttributes('name') }}>{{ $offer->name }}</h3>

                    @unless ($offer->isHourly())
                        <p class="course-offer-students">
                            <span data-en="Students" data-ar="عدد الطلاب" data-zh="学生人数">Students</span>:
                            <strong>{{ number_format($offer->count_student) }}</strong>
                        </p>
                    @endunless

                    <div class="pricing-price">
                        <strong>${{ number_format((float) $offer->price_after_discount, 2) }}</strong>
                        @if ($offer->isHourly())
                            <span data-en="/ hour" data-ar="/ ساعة" data-zh="/ 小时">/ hour</span>
                        @endif
                        <del>${{ number_format((float) $offer->price, 2) }}</del>
                    </div>

                    <div class="pricing-details">
                        <span>
                            @if ($offer->isHourly())
                                <span data-en="Number of hours" data-ar="عدد الساعات" data-zh="课时数">Number of hours</span>:
                            @else
                                <span data-en="Course duration" data-ar="مدة الكورس" data-zh="课程时长">Course duration</span>:
                            @endif
                            <span data-en="{{ $courseHours }} {{ $durationLabel }}"
                                  data-ar="{{ $course->durationLabel() }}"
                                  data-zh="{{ $courseHours }} 小时">
                                {{ $courseHours }} {{ $durationLabel }}
                            </span>
                        </span>

                        @if (! $offer->isHourly() && $hourlyPrice !== null)
                            <span>
                                <span data-en="Hourly price" data-ar="سعر الساعة" data-zh="每小时价格">Hourly price</span>:
                                <strong>${{ number_format($hourlyPrice, 2) }}</strong>
                                <del>${{ number_format($offer->originalHourlyPriceFor($course), 2) }}</del>
                            </span>
                        @endif
                    </div>

                    @if ($offer->isHourly())
                        <span class="pricing-saving"
                              data-en="You save ${{ $hourlySavings }} per hour (${{ $savings }} in total)"
                              data-ar="توفر ${{ $hourlySavings }} في الساعة (بإجمالي ${{ $savings }})"
                              data-zh="每小时节省 ${{ $hourlySavings }}（共节省 ${{ $savings }}）">
                            You save ${{ $hourlySavings }} per hour (${{ $savings }} in total)
                        </span>
                    @else
                        <span class="pricing-saving"
                              data-en="You save ${{ $savings }}"
                              data-ar="توفر ${{ $savings }}"
                              data-zh="节省 ${{ $savings }}">
                            You save ${{ $savings }}
                        </span>
                    @endif

                    <span class="pricing-select-label">
                        <i class="far fa-circle" aria-hidden="true"></i>
                        <span>Select this offer</span>
                    </span>
                </button>
            @endforeach
        </div>
    @endif

    <!-- SELECTED PRICE SUMMARY -->
    @if ($course->offers->isNotEmpty())
        <div class="pricing-summary">

            <div>
                <span data-en="YOUR SELECTED OFFER" data-ar="العرض المختار" data-zh="已选优惠">
                    YOUR SELECTED OFFER
                </span>

                <h3 id="selectedPlanName"
                    data-en="Choose an offer"
                    data-ar="اختر عرضًا"
                    data-zh="请选择优惠">
                    Choose an offer
                </h3>

                <p id="selectedPlanHours"
                   data-en="Select an offer to see its course duration."
                   data-ar="اختر عرضًا لعرض مدة الكورس."
                   data-zh="选择优惠以查看课程时长。">
                    Select an offer to see its course duration.
                </p>
            </div>

            <div class="pricing-summary-price">
                <span data-en="Course Fee" data-ar="رسوم البرنامج" data-zh="课程费用">
                    Course Fee
                </span>

                <strong id="selectedPlanPrice" aria-live="polite">—</strong>
            </div>

            <button type="button" class="course-book-btn" id="bookSelectedPlan" disabled>

                <span data-en="Book This Plan" data-ar="احجز هذا النظام" data-zh="预订此方案">
                    Book This Plan
                </span>

                <i class="fas fa-arrow-right"></i>

            </button>

        </div>

        <p class="pricing-disclaimer" data-en="All prices are in USD. Prices shown are after the applicable discount."
            data-ar="جميع الأسعار بالدولار الأمريكي، والأسعار المعروضة بعد تطبيق الخصم." data-zh="所有价格均以美元计价，显示价格已扣除相应折扣。">
            All prices are in USD. Prices shown are after the applicable discount.
        </p>
    @endif

</section>
            </main>


             <aside class="course-details-sidebar" aria-label="Course information">

                <div class="course-info-card">

                    <div class="course-info-card-heading">
                        <span data-en="COURSE OVERVIEW" data-ar="نظرة عامة على الدورة" data-zh="课程概览">COURSE OVERVIEW</span>
                        <i class="fas fa-graduation-cap" aria-hidden="true"></i>
                    </div>

                     <div class="course-info-item">
                        <span class="course-info-icon">
                            <i class="far fa-clock" aria-hidden="true"></i>
                        </span>
                        <div>
                            <small data-en="Course Duration" data-ar="مدة الدورة" data-zh="课程时长">Course Duration</small>
                            <strong {{ \App\Models\ProgramDetail::translationDataAttributes($course->durationTranslations()) }}>{{ $course->durationTranslations()['en'] }}</strong>
                        </div>
                    </div>

                     <div class="course-info-item">
                        <span class="course-info-icon">
                            <i class="fas fa-layer-group" aria-hidden="true"></i>
                        </span>
                        <div>
                            <small data-en="Number of Levels" data-ar="عدد المستويات" data-zh="课程级别数量">Number of Levels</small>
                            <strong>{{ $course->number_of_levels }}</strong>
                        </div>
                    </div>

                     <div class="course-info-item">
                        <span class="course-info-icon">
                            <i class="fas fa-user-tie" aria-hidden="true"></i>
                        </span>
                        <div>
                            <small data-en="Course Instructor" data-ar="مدرس الدورة" data-zh="课程教师">Course Instructor</small>
                            <strong {{ $course->translationAttributes('course_instructor') }}>{{ $course->course_instructor }}</strong>
                        </div>
                    </div>
{{--
                     <div class="course-info-item course-price-item">
                        <span class="course-info-icon">
                            <i class="fas fa-tag" aria-hidden="true"></i>
                        </span>
                        <div>
                            <small data-en="Course Price" data-ar="سعر الدورة" data-zh="课程价格">Course Price</small>
                            <strong class="course-price">${{ $course->priceLabel() }}</strong>
                        </div>
                    </div> --}}

                    <div class="course-info-separator"></div>

                     <button type="button" class="course-book-btn" id="openCourseBooking">
                        <span data-en="Apply for This Course" data-ar="قدّم على هذه الدورة" data-zh="报名此课程">Apply for This Course</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </button>

                    <p class="course-book-note"
                       data-en="Fill in the application form and our team will contact you."
                       data-ar="املأ نموذج التقديم وسيتواصل معك فريقنا."
                       data-zh="填写报名表，我们的团队将与你联系。">
                        Fill in the application form and our team will contact you.
                    </p>

                </div>


                 <div class="course-help-card">

                    <div class="course-help-icon">
                        <i class="fas fa-comments" aria-hidden="true"></i>
                    </div>

                    <h3 data-en="Need More Information?" data-ar="هل تحتاج إلى مزيد من المعلومات؟" data-zh="需要更多信息？">Need More Information?</h3>

                    <p data-en="Have questions about this course? Contact our team for guidance about the course and registration."
                       data-ar="هل لديك أسئلة حول هذه الدورة؟ تواصل مع فريقنا للحصول على المساعدة بشأن الدورة والتسجيل."
                       data-zh="对本课程有疑问？欢迎联系我们的团队，了解课程和报名信息。">
                        Have questions about this course? Contact our team for guidance about the course and registration.
                    </p>

                    <a href="{{ route('frontend.contact') }}">
                        <span data-en="Contact Our Team" data-ar="تواصل مع فريقنا" data-zh="联系我们">Contact Our Team</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>

                </div>

            </aside>

        </div>

    </div>

</section>



<div class="course-booking-modal" id="courseBookingModal" aria-hidden="true">

    <div class="course-booking-backdrop" id="courseBookingBackdrop"></div>

    <div class="course-booking-dialog" role="dialog" aria-modal="true" aria-labelledby="bookingFormTitle">

        <button type="button" class="course-booking-close" id="closeCourseBooking" aria-label="Close">
            <i class="fas fa-times"></i>
        </button>

        <div class="booking-form-header">

            <div class="booking-form-icon">
                <i class="fas fa-user-edit"></i>
            </div>

            <span data-en="START YOUR LEARNING JOURNEY" data-ar="ابدأ رحلتك التعليمية" data-zh="开启你的学习旅程">START YOUR LEARNING JOURNEY</span>

            <h2 id="bookingFormTitle" data-en="Course Application" data-ar="التقديم على الدورة" data-zh="课程报名">Course Application</h2>

            <p data-en="Complete the form below and our team will contact you."
               data-ar="املأ النموذج التالي وسيتواصل معك فريقنا."
               data-zh="请填写以下表格，我们的团队将与你联系。">
                Complete the form below and our team will contact you.
            </p>

        </div>

        <form id="courseApplicationForm"
              method="POST"
              action="{{ route('frontend.course.apply', ['course' => $course->id]) }}"
              data-store-url="{{ route('frontend.course.apply', ['course' => $course->id]) }}"
              data-course-name="{{ $course->displayName() }} — {{ $course->course_instructor }}"
              data-whatsapp-number="{{ $siteSetting?->whatsapp_number }}">
            @csrf

            <div class="booking-form-grid">

                <div class="booking-field full-width">
                    <label for="bookingCourseName" data-en="Selected Course" data-ar="الدورة المختارة" data-zh="所选课程">Selected Course</label>
                    <input type="text" id="bookingCourseName" value="{{ $course->displayName() }} — {{ $course->course_instructor }}" readonly>
                </div>

                <div class="booking-field full-width">
                    <label for="bookingOffer">
                        <span data-en="Available Offer" data-ar="العرض المتاح" data-zh="可选优惠">Available Offer</span>
                        @if ($course->offers->isNotEmpty())
                            <span aria-hidden="true">*</span>
                        @endif
                    </label>
                    <select id="bookingOffer"
                            name="offer_id"
                            @if ($course->offers->isNotEmpty()) required @endif>
                        @if ($course->offers->isEmpty())
                            <option value=""
                                    selected
                                    data-en="No offers are available for this course."
                                    data-ar="لا توجد عروض متاحة لهذا الكورس."
                                    data-zh="此课程暂无可用优惠。">
                                No offers are available for this course.
                            </option>
                        @else
                            <option value=""
                                    selected
                                    data-en="Select an offer"
                                    data-ar="اختر عرضًا"
                                    data-zh="请选择优惠">
                                Select an offer
                            </option>
                            @foreach ($course->offers as $offer)
                                <option value="{{ $offer->id }}" {{ \App\Models\Offer::translationDataAttributes($offer->optionLabelTranslations($course)) }}>{{ $offer->optionLabelTranslations($course)['en'] }}</option>
                            @endforeach
                        @endif
                    </select>
                    @if ($course->offers->isNotEmpty())
                        <small class="booking-field-hint"
                               data-en="The selected offer and its course-specific prices will be saved with your application."
                               data-ar="سيتم حفظ العرض المحدد وأسعاره الخاصة بهذا الكورس مع طلب التسجيل."
                               data-zh="所选优惠及其课程专属价格将与报名申请一同保存。">
                            The selected offer and its course-specific prices will be saved with your application.
                        </small>
                    @endif
                </div>

                <div class="booking-field full-width">
                    <label for="bookingFullName" data-en="Full Name *" data-ar="الاسم بالكامل *" data-zh="姓名 *">Full Name *</label>
                    <input type="text"
                           id="bookingFullName"
                           name="fullName"
                           maxlength="150"
                           placeholder="Enter your full name"
                           data-en-placeholder="Enter your full name"
                           data-ar-placeholder="أدخل اسمك بالكامل"
                           data-zh-placeholder="请输入姓名"
                           autocomplete="name"
                           required>
                </div>

                <div class="booking-field">
                    <label data-en="Gender *" data-ar="النوع *" data-zh="性别 *">Gender *</label>
                    <div class="booking-radio-group">
                        <label class="booking-radio">
                            <input type="radio" name="gender" value="male" required>
                            <span data-en="Male" data-ar="ذكر" data-zh="男">Male</span>
                        </label>
                        <label class="booking-radio">
                            <input type="radio" name="gender" value="female">
                            <span data-en="Female" data-ar="أنثى" data-zh="女">Female</span>
                        </label>
                    </div>
                </div>

                <div class="booking-field">
                    <label for="bookingPhone" data-en="WhatsApp Number *" data-ar="رقم الواتساب *" data-zh="WhatsApp号码 *">WhatsApp Number *</label>
                    <input type="tel"
                           id="bookingPhone"
                           name="phone"
                           placeholder="+20 1XX XXX XXXX"
                           data-en-placeholder="Include country code, e.g. +201XXXXXXXXX"
                           data-ar-placeholder="أدخل رمز الدولة ورقم الهاتف"
                           data-zh-placeholder="请输入国家代码和电话号码"
                           autocomplete="tel"
                           pattern="^\+[1-9]\d{7,14}$"
                           required>
                    <small class="booking-field-hint" data-en="Include your country code, e.g. +20" data-ar="أدخل رمز الدولة، مثال: +20" data-zh="请填写国家代码，例如：+20">Include your country code, e.g. +20</small>
                </div>

                <div class="booking-field">
                    <label for="bookingLevel" data-en="Current Level *" data-ar="المستوى الحالي *" data-zh="当前水平 *">Current Level *</label>
                    <select id="bookingLevel" name="current_level" required>
                        <option value="" data-en="Select your level" data-ar="اختر مستواك" data-zh="请选择水平">Select your level</option>
                        <option value="beginner" data-en="Beginner" data-ar="مبتدئ" data-zh="初级">Beginner</option>
                        <option value="intermediate" data-en="Intermediate" data-ar="متوسط" data-zh="中级">Intermediate</option>
                        <option value="advanced" data-en="Advanced" data-ar="متقدم" data-zh="高级">Advanced</option>
                    </select>
                </div>

                <div class="booking-field">
                    <label for="bookingNationality" data-en="Nationality *" data-ar="الجنسية *" data-zh="国籍 *">Nationality *</label>
                    <input type="text"
                           id="bookingNationality"
                           name="nationality"
                           maxlength="100"
                           placeholder="Your nationality"
                           data-en-placeholder="Your nationality"
                           data-ar-placeholder="أدخل جنسيتك"
                           data-zh-placeholder="请输入国籍"
                           required>
                </div>

                <div class="booking-field">
                    <label for="bookingCity" data-en="City of Residence *" data-ar="مدينة الإقامة *" data-zh="居住城市 *">City of Residence *</label>
                    <input type="text"
                           id="bookingCity"
                           name="city"
                           maxlength="100"
                           placeholder="Your city"
                           data-en-placeholder="Your city"
                           data-ar-placeholder="أدخل مدينة إقامتك"
                           data-zh-placeholder="请输入居住城市"
                           required>
                </div>

                <div class="booking-field">
                    <label for="bookingAge" data-en="Age *" data-ar="العمر *" data-zh="年龄 *">Age *</label>
                    <input type="number"
                           id="bookingAge"
                           name="age"
                           min="1"
                           max="120"
                           placeholder="Your age"
                           data-en-placeholder="Your age"
                           data-ar-placeholder="أدخل عمرك"
                           data-zh-placeholder="请输入年龄"
                           required>
                </div>

                <div class="booking-field full-width">
                    <label data-en="Preferred Language for Communication *" data-ar="لغة التواصل المفضلة *" data-zh="首选沟通语言 *">Preferred Language for Communication *</label>
                    <div class="booking-radio-group">
                        <label class="booking-radio">
                            <input type="radio" name="language_communication" value="ar" required>
                            <span data-en="Arabic" data-ar="العربية" data-zh="阿拉伯语">Arabic</span>
                        </label>
                        <label class="booking-radio">
                            <input type="radio" name="language_communication" value="en">
                            <span data-en="English" data-ar="الإنجليزية" data-zh="英语">English</span>
                        </label>
                        <label class="booking-radio">
                            <input type="radio" name="language_communication" value="both">
                           <span data-en="Either" data-ar="أيٌّ منهما" data-zh="两者中的任意一个">Either</span>
                        </label>
                    </div>
                </div>

                <div class="booking-field full-width">
                    <label data-en="Preferred Learning Mode *" data-ar="طريقة التعلم المفضلة *" data-zh="首选学习方式 *">Preferred Learning Mode *</label>
                    <div class="booking-radio-group">
                        <label class="booking-radio">
                            <input type="radio" name="learning_mode" value="online" required>
                            <span data-en="Online" data-ar="عن بُعد" data-zh="线上">Online</span>
                        </label>
                        <label class="booking-radio">
                            <input type="radio" name="learning_mode" value="in_person">
                            <span data-en="Face to Face" data-ar="وجهاً لوجه" data-zh="面对面">Face to Face</span>
                        </label>
                        <label class="booking-radio">
                            <input type="radio" name="learning_mode" value="hybrid">
                            <span data-en="Both are OK" data-ar="كلاهما مناسب" data-zh="两种方式都可以">Both are OK</span>
                        </label>
                    </div>
                </div>

                <div class="booking-field full-width">
                    <label for="bookingObjectives" data-en="Main Learning Objectives" data-ar="أهداف التعلم الرئيسية" data-zh="主要学习目标">Main Learning Objectives</label>
                    <textarea id="bookingObjectives"
                              name="message_note"
                              rows="4"
                              maxlength="5000"
                              placeholder="Tell us what you would like to achieve..."
                              data-en-placeholder="Tell us what you would like to achieve..."
                              data-ar-placeholder="أخبرنا بما ترغب في تحقيقه من خلال الدورة..."
                              data-zh-placeholder="请告诉我们你希望通过课程实现什么目标..."></textarea>
                </div>

            </div>

            <div class="booking-form-footer">

                <p data-en="Your application will be saved and sent to our team through WhatsApp."
                   data-ar="سيتم حفظ طلبك وإرساله إلى فريقنا عبر واتساب."
                   data-zh="你的报名信息将被保存并通过 WhatsApp 发送给我们的团队。">
                    Your application will be saved and sent to our team through WhatsApp.
                </p>

                <button type="submit" class="booking-submit-btn">
                    <i class="fab fa-whatsapp"></i>
                    <span data-en="Submit Application" data-ar="إرسال طلب التقديم" data-zh="提交报名">Submit Application</span>
                </button>

            </div>

        </form>

    </div>

</div>
  </main>


 @include('frontend.partials.Footer')




    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        (() => {
            const modal = document.getElementById('courseBookingModal');
            const form = document.getElementById('courseApplicationForm');

            if (!modal || !form) {
                return;
            }

            const fullNameInput = document.getElementById('bookingFullName');
            const phoneInput = document.getElementById('bookingPhone');
            const submitButton = form.querySelector('.booking-submit-btn');
            const whatsappNumber = @json($siteSetting?->whatsappLinkNumber() ?? '201130947464');
            const courseName = @json($course->displayName() . ' — ' . $course->course_instructor);

            const openModal = () => {
                modal.classList.add('active');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('booking-modal-open');
                window.setTimeout(() => fullNameInput?.focus(), 150);
            };

            const closeModal = () => {
                modal.classList.remove('active');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('booking-modal-open');
            };

            document.getElementById('openCourseBooking')?.addEventListener('click', event => {
                event.preventDefault();
                openModal();
            });
            document.getElementById('closeCourseBooking')?.addEventListener('click', closeModal);
            document.getElementById('courseBookingBackdrop')?.addEventListener('click', closeModal);
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape' && modal.classList.contains('active')) {
                    closeModal();
                }
            });

            const currentLanguage = () => {
                const lang = document.documentElement.lang.toLowerCase();

                return lang.startsWith('ar') ? 'ar' : (lang.startsWith('zh') ? 'zh' : 'en');
            };

            const offerCards = [...document.querySelectorAll('.course-offer-card')];
            const bookingOffer = form.querySelector('[name="offer_id"]');
            const selectedPlanName = document.getElementById('selectedPlanName');
            const selectedPlanHours = document.getElementById('selectedPlanHours');
            const selectedPlanPrice = document.getElementById('selectedPlanPrice');
            const bookSelectedPlan = document.getElementById('bookSelectedPlan');
            let selectedOfferCard = null;

            const offerLabels = {
                en: {
                    choose: 'Choose an offer',
                    duration: 'Select an offer to see its course duration.',
                    select: 'Select this offer',
                    selected: 'Selected',
                    perHour: '/ hour',
                },
                ar: {
                    choose: 'اختر عرضًا',
                    duration: 'اختر عرضًا لعرض مدة الكورس.',
                    select: 'اختر هذا العرض',
                    selected: 'تم الاختيار',
                    perHour: '/ ساعة',
                },
                zh: {
                    choose: '请选择优惠',
                    duration: '选择优惠以查看课程时长。',
                    select: '选择此优惠',
                    selected: '已选择',
                    perHour: '/ 小时',
                },
            };

            const updateOfferSelection = () => {
                const lang = currentLanguage();
                const labels = offerLabels[lang];

                offerCards.forEach(card => {
                    const isSelected = card === selectedOfferCard;
                    const icon = card.querySelector('.pricing-select-label i');
                    const label = card.querySelector('.pricing-select-label span');

                    card.classList.toggle('selected', isSelected);
                    card.setAttribute('aria-pressed', String(isSelected));
                    icon?.classList.toggle('fa-check-circle', isSelected);
                    icon?.classList.toggle('fa-circle', !isSelected);
                    icon?.classList.toggle('fas', isSelected);
                    icon?.classList.toggle('far', !isSelected);

                    if (label) {
                        label.textContent = isSelected ? labels.selected : labels.select;
                    }
                });

                if (selectedPlanName) {
                    selectedPlanName.textContent = selectedOfferCard
                        ? selectedOfferCard.querySelector('h3')?.textContent.trim() || labels.choose
                        : labels.choose;
                }

                if (selectedPlanHours) {
                    if (selectedOfferCard) {
                        const durationKey = `duration${lang.charAt(0).toUpperCase()}${lang.slice(1)}`;
                        selectedPlanHours.textContent = selectedOfferCard.dataset[durationKey] || '';
                    } else {
                        selectedPlanHours.textContent = labels.duration;
                    }
                }

                if (selectedPlanPrice) {
                    const priceUnit = selectedOfferCard?.dataset.offerHourly === 'true' ? ` ${labels.perHour}` : '';

                    selectedPlanPrice.textContent = selectedOfferCard
                        ? `$${selectedOfferCard.dataset.offerPrice}${priceUnit}`
                        : '—';
                }

                if (bookingOffer) {
                    bookingOffer.value = selectedOfferCard?.dataset.offerId || '';
                }

                if (bookSelectedPlan) {
                    bookSelectedPlan.disabled = !selectedOfferCard;
                }
            };

            offerCards.forEach(card => {
                card.addEventListener('click', () => {
                    selectedOfferCard = card;
                    updateOfferSelection();
                });
            });

            bookingOffer?.addEventListener('change', () => {
                selectedOfferCard = offerCards.find(card => card.dataset.offerId === bookingOffer.value) || null;
                updateOfferSelection();
            });

            bookSelectedPlan?.addEventListener('click', () => {
                if (!selectedOfferCard) {
                    return;
                }

                openModal();
            });

            const updatePlaceholders = () => {
                const lang = currentLanguage();

                form.querySelectorAll('[data-en-placeholder]').forEach(input => {
                    const placeholder = input.getAttribute(`data-${lang}-placeholder`);

                    if (placeholder) {
                        input.placeholder = placeholder;
                    }
                });
            };

            const updateLocalizedForm = () => {
                updatePlaceholders();
                updateOfferSelection();
            };

            updateLocalizedForm();
            new MutationObserver(updateLocalizedForm).observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['lang'],
            });

            const fieldLabel = name => {
                const field = form.querySelector(`[name="${name}"]`);

                if (!field) {
                    return '';
                }

                if (field.type === 'radio') {
                    const checked = form.querySelector(`[name="${name}"]:checked`);

                    return checked?.closest('label')?.querySelector('span')?.textContent.trim() || '';
                }

                if (field.tagName === 'SELECT') {
                    return field.value ? field.options[field.selectedIndex]?.text.trim() || '' : '';
                }

                return field.value.trim();
            };

            phoneInput?.addEventListener('input', () => phoneInput.setCustomValidity(''));

            form.addEventListener('submit', async event => {
                event.preventDefault();

                if (!/^\+[1-9]\d{7,14}$/.test(phoneInput?.value.trim() || '')) {
                    phoneInput?.setCustomValidity('أدخل رقم واتساب صحيحًا مع مفتاح الدولة، مثل +201234567890.');
                }

                if (!form.reportValidity()) {
                    return;
                }

                const message = [
                    '*طلب تقديم جديد على دورة - EduMentra*',
                    '',
                    `📌 *الدورة:* ${courseName}`,
                    `💰 *العرض المختار:* ${fieldLabel('offer_id') || 'لا يوجد عرض'}`,
                    `👤 *الاسم:* ${fieldLabel('fullName')}`,
                    `⚧ *النوع:* ${fieldLabel('gender')}`,
                    `📱 *رقم الواتساب:* ${fieldLabel('phone')}`,
                    `📊 *المستوى الحالي:* ${fieldLabel('current_level')}`,
                    `🌍 *الجنسية:* ${fieldLabel('nationality')}`,
                    `🏙 *المدينة:* ${fieldLabel('city')}`,
                    `🎂 *العمر:* ${fieldLabel('age')}`,
                    `🗣 *لغة التواصل:* ${fieldLabel('language_communication')}`,
                    `💻 *نمط التعلم:* ${fieldLabel('learning_mode')}`,
                    `📝 *أهداف التعلم:* ${fieldLabel('message_note') || 'لا توجد'}`,
                ].join('\n');

                // Open the window synchronously so pop-up blockers allow it, then point it at WhatsApp after saving.
                const whatsappWindow = window.open('', '_blank');
                const originalButtonHtml = submitButton.innerHTML;

                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        whatsappWindow?.close();

                        const errors = Object.values(data.errors || {}).map(messages => `- ${messages[0]}`);

                        alert(errors.length
                            ? ['يرجى تصحيح الأخطاء التالية:', ...errors].join('\n')
                            : 'حدث خطأ أثناء إرسال الطلب. يرجى المحاولة مرة أخرى.');

                        return;
                    }

                    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;

                    if (whatsappWindow) {
                        whatsappWindow.location.href = whatsappUrl;
                    } else {
                        window.location.href = whatsappUrl;
                    }

                    form.reset();
                    closeModal();
                    alert('تم إرسال طلب التقديم بنجاح. سيتواصل معك فريقنا قريبًا.');
                } catch (error) {
                    whatsappWindow?.close();
                    alert('حدث خطأ في الاتصال. يرجى المحاولة مرة أخرى.');
                } finally {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalButtonHtml;
                }
            });
        })();
    </script>

  </body>
</html>
