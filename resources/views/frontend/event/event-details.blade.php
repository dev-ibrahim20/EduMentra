<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>{{ $event->title }} | EduMentra</title>

<meta name="description" content="{{ $event->description }}">

<meta name="robots" content="index, follow">

<link rel="canonical" href="{{ route('frontend.event-details', ['event' => $event->slug]) }}">

<meta property="og:type" content="event">
<meta property="og:title" content="{{ $event->title }} | EduMentra">
<meta property="og:description" content="{{ $event->description }}">
<meta property="og:url" content="{{ route('frontend.event-details', ['event' => $event->slug]) }}">
<meta property="og:image"
      content="{{ $event->picture ? asset('storage/'.$event->picture) : asset('images/logo.png') }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $event->title }} | EduMentra">
<meta name="twitter:description" content="{{ $event->description }}">
<meta name="twitter:image"
      content="{{ $event->picture ? asset('storage/'.$event->picture) : asset('images/logo.png') }}">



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

    <style>
        .success-message {
            text-align: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            color: white;
            animation: fadeIn 0.5s ease-in-out;
        }

        .success-icon {
            font-size: 64px;
            margin-bottom: 20px;
            animation: scaleIn 0.5s ease-in-out;
        }

        .success-message h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            font-family: 'Cairo', sans-serif;
        }

        .success-message p {
            font-size: 16px;
            opacity: 0.95;
            margin-bottom: 24px;
            line-height: 1.6;
            font-family: 'Cairo', sans-serif;
        }

        .success-close-btn {
            background: white;
            color: #667eea;
            border: none;
            padding: 12px 32px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Cairo', sans-serif;
        }

        .success-close-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
    </style>






  </head>

  <body>


  @include('frontend.partials.Navbar')
  <main>




<section class="event-details-section" id="eventDetails">

    <div class="container">

         <nav class="event-details-breadcrumb" aria-label="Breadcrumb">

            <a href="{{ route('home') }}"
               data-en="Home"
               data-ar="الرئيسية"
               data-zh="首页">
                Home
            </a>

            <i class="fas fa-chevron-right" aria-hidden="true"></i>

            <a href="{{ route('frontend.events') }}"
               data-en="Events"
               data-ar="الفعاليات"
               data-zh="活动">
                Events
            </a>

            <i class="fas fa-chevron-right" aria-hidden="true"></i>

            <span aria-current="page" {{ $event->translationAttributes('title') }}>{{ $event->title }}</span>

        </nav>


         <div class="event-details-header">

            <div class="event-details-category">

                <i class="fas fa-comments" aria-hidden="true"></i>

                <span data-en="ARABIC CONVERSATION EXPERIENCE"
                      data-ar="تجربة محادثة باللغة العربية"
                      data-zh="阿拉伯语交流体验">
                    ARABIC CONVERSATION EXPERIENCE
                </span>

            </div>

            <h1 {{ $event->translationAttributes('title') }}>{{ $event->title }}</h1>

            <p {{ $event->translationAttributes('description') }}>{{ $event->description }}</p>

        </div>


         <div class="event-details-layout">


             <div class="event-details-main">


                 <div class="event-details-image">
                    @if ($event->picture)
                    <img src="{{ asset('storage/'.$event->picture) }}"
                         alt="{{ $event->title }}"
                         loading="eager"
                         fetchpriority="high"
                         decoding="async">
                    @else
                    <div class="event-details-empty-media"
                         role="img"
                         aria-label="لا توجد صورة لهذه الفعالية">
                        <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                        <span data-en="No event image available"
                              data-ar="لا توجد صورة متاحة لهذه الفعالية"
                              data-zh="暂无活动图片">لا توجد صورة متاحة لهذه الفعالية</span>
                    </div>
                    @endif

                    <span class="event-image-label" {{ $event->translationAttributes('name') }}>{{ $event->name }}</span>

                </div>


                 <div class="event-details-content">

                    <span class="event-section-label"
                          data-en="ABOUT THE EVENT"
                          data-ar="عن الفعالية"
                          data-zh="活动介绍">
                        ABOUT THE EVENT
                    </span>

                    <h2 {{ $event->translationAttributes('name') }}>{{ $event->name }}</h2>
                    @if (filled($event->second_description))
                        <p {{ $event->translationAttributes('second_description') }}>{{ $event->second_description }}</p>
                    @else
                        <p class="event-empty-content"
                           data-en="Detailed information is not available yet."
                           data-ar="لا توجد تفاصيل إضافية متاحة حاليًا لهذه الفعالية."
                           data-zh="目前暂无此活动的详细信息。">
                            لا توجد تفاصيل إضافية متاحة حاليًا لهذه الفعالية.
                        </p>
                    @endif

                </div>


                 <div class="event-expect-section">

                    <span class="event-section-label"
                          data-en="THE EXPERIENCE"
                          data-ar="التجربة"
                          data-zh="活动体验">
                        THE EXPERIENCE
                    </span>

                    <h2 data-en="What to Expect"
                        data-ar="ماذا تتوقع من الفعالية؟"
                        data-zh="你将体验什么？">
                        What to Expect
                    </h2>

                    <div class="event-expect-grid">


                         <div class="event-expect-card">

                            <div class="event-expect-icon">
                                <i class="fas fa-comments" aria-hidden="true"></i>
                            </div>

                            <h3 data-en="Guided Conversations"
                                data-ar="محادثات موجهة"
                                data-zh="引导式对话">
                                Guided Conversations
                            </h3>

                            <p data-en="Discuss familiar, everyday topics and practise useful Arabic expressions through friendly conversations."
                               data-ar="ناقش موضوعات مألوفة من الحياة اليومية، ومارس التعبيرات العربية المفيدة من خلال محادثات ودية."
                               data-zh="通过友好的交流讨论日常熟悉的话题，并练习实用的阿拉伯语表达。">
                                Discuss familiar, everyday topics and
                                practise useful Arabic expressions through
                                friendly conversations.
                            </p>

                        </div>


                         <div class="event-expect-card">

                            <div class="event-expect-icon">
                                <i class="fas fa-users" aria-hidden="true"></i>
                            </div>

                            <h3 data-en="Meet Fellow Learners"
                                data-ar="تعرّف على متعلمين آخرين"
                                data-zh="结识其他学习者">
                                Meet Fellow Learners
                            </h3>

                            <p data-en="Connect with people who share an interest in learning Arabic and exploring its culture."
                               data-ar="تواصل مع أشخاص يشاركونك الاهتمام بتعلم اللغة العربية واكتشاف ثقافتها."
                               data-zh="与同样对学习阿拉伯语和探索其文化感兴趣的人建立联系。">
                                Connect with people who share an interest
                                in learning Arabic and exploring its culture.
                            </p>

                        </div>


                         <div class="event-expect-card">

                            <div class="event-expect-icon">
                                <i class="fas fa-microphone" aria-hidden="true"></i>
                            </div>

                            <h3 data-en="Build Speaking Confidence"
                                data-ar="عزّز ثقتك في التحدث"
                                data-zh="增强口语表达信心">
                                Build Speaking Confidence
                            </h3>

                            <p data-en="Use Arabic in conversation and become more comfortable expressing your thoughts and ideas."
                               data-ar="استخدم اللغة العربية في المحادثة، واكتسب مزيدًا من الراحة في التعبير عن أفكارك وآرائك."
                               data-zh="在对话中使用阿拉伯语，更自在地表达自己的想法和观点。">
                                Use Arabic in conversation and become
                                more comfortable expressing your thoughts
                                and ideas.
                            </p>

                        </div>


                         <div class="event-expect-card">

                            <div class="event-expect-icon">
                                <i class="fas fa-mug-hot" aria-hidden="true"></i>
                            </div>

                            <h3 data-en="A Welcoming Atmosphere"
                                data-ar="أجواء ترحيبية"
                                data-zh="友好轻松的氛围">
                                A Welcoming Atmosphere
                            </h3>

                            <p data-en="Enjoy a relaxed social setting where you can practise, participate, and learn at your own pace."
                               data-ar="استمتع بأجواء اجتماعية مريحة تتيح لك الممارسة والمشاركة والتعلم بالوتيرة التي تناسبك."
                               data-zh="在轻松的社交环境中，按照自己的节奏练习、参与和学习。">
                                Enjoy a relaxed social setting where you
                                can practise, participate, and learn
                                at your own pace.
                            </p>

                        </div>


                    </div>

                </div>

            </div>



             <aside class="event-details-sidebar">

                <div class="event-info-card">

                    <div class="event-info-heading">

                        <span data-en="EVENT INFORMATION"
                              data-ar="معلومات الفعالية"
                              data-zh="活动信息">
                            EVENT INFORMATION
                        </span>

                        <i class="fas fa-calendar-check"
                           aria-hidden="true"></i>

                    </div>


                     <div class="event-info-item">

                        <div class="event-info-icon">
                            <i class="far fa-calendar" aria-hidden="true"></i>
                        </div>

                        <div>
                            <span data-en="Date"
                                  data-ar="التاريخ"
                                  data-zh="日期">
                                Date
                            </span>

                            <strong>{{ $event->date->format('d/m/Y') }}</strong>
                        </div>
                    </div>

                     <div class="event-info-item">
                        <div class="event-info-icon">
                            <i class="fas fa-hourglass-half" aria-hidden="true"></i>
                        </div>
                        <div>
                            <span data-en="Duration"
                                  data-ar="المدة"
                                  data-zh="时长">Duration</span>
                            <strong>
                                {{ rtrim(rtrim(number_format((float) $event->time, 2, '.', ''), '0'), '.') }}
                                {{ $event->duration_unit === 'hours' ? 'ساعة' : 'يوم' }}
                            </strong>
                        </div>
                    </div>


                     <div class="event-info-item">

                        <div class="event-info-icon">
                            <i class="far fa-clock" aria-hidden="true"></i>
                        </div>

                        <div>
                            <span data-en="Time"
                                  data-ar="الوقت"
                                  data-zh="时间">
                                Time
                            </span>

                            <strong>{{ substr((string) $event->event_time, 0, 5) }}</strong>
                        </div>

                    </div>


                     <div class="event-info-item">

                        <div class="event-info-icon">
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                        </div>

                        <div>
                            <span data-en="Location"
                                  data-ar="المكان"
                                  data-zh="地点">
                                Location
                            </span>

                            <strong {{ $event->translationAttributes('location') }}>{{ $event->location }}</strong>
                        </div>

                    </div>


                     <div class="event-info-item">

                        <div class="event-info-icon">
                            <i class="fas fa-comments" aria-hidden="true"></i>
                        </div>

                        <div>
                            <span data-en="Event Type"
                                  data-ar="نوع الفعالية"
                                  data-zh="活动类型">
                                Event Type
                            </span>

                            <strong {{ $event->translationAttributes('name') }}>{{ $event->name }}</strong>
                        </div>

                    </div>


                     <div class="event-info-item">

                        <div class="event-info-icon">
                            <i class="fas fa-tag" aria-hidden="true"></i>
                        </div>

                        <div>
                            <span data-en="Event Price"
                                  data-ar="سعر الفعالية"
                                  data-zh="活动价格">
                                Event Price
                            </span>

                            <strong class="event-price">{{ number_format((float) $event->event_price, 2) }}</strong>
                        </div>

                    </div>


                    <div class="event-info-separator"></div>


                    <!-- Registration -->
                    <button type="button"
                            class="event-register-btn"
                            id="openEventRegistration">

                        <span data-en="Register Now"
                              data-ar="سجّل الآن"
                              data-zh="立即报名">
                            Register Now
                        </span>

                        <i class="fas fa-arrow-right" aria-hidden="true"></i>

                    </button>


                    <p class="event-register-note"
                       data-en="Contact our team for registration details, availability, and event updates."
                       data-ar="تواصل مع فريقنا لمعرفة تفاصيل التسجيل والأماكن المتاحة وآخر تحديثات الفعالية."
                       data-zh="联系我们的团队，了解报名详情、名额情况和活动最新消息。">
                        Contact our team for registration details,
                        availability, and event updates.
                    </p>

                </div>


                 <div class="event-sidebar-note">

                    <i class="fas fa-lightbulb" aria-hidden="true"></i>

                    <p data-en="Have a question about the Arabic Language Café? Our team will be happy to help you."
                       data-ar="هل لديك سؤال حول مقهى اللغة العربية؟ يسعد فريقنا بمساعدتك."
                       data-zh="对阿拉伯语咖啡馆有疑问？我们的团队很乐意为你提供帮助。">
                        Have a question about the Arabic Language Café?
                        Our team will be happy to help you.
                    </p>

                </div>

            </aside>

        </div>

    </div>

</section>

<div class="course-booking-modal"
     id="courseBookingModal"
     aria-hidden="true">

    <div class="course-booking-backdrop"
         id="courseBookingBackdrop"></div>

    <div class="course-booking-dialog"
         role="dialog"
         aria-modal="true"
         aria-labelledby="bookingFormTitle">

        <button type="button"
                class="course-booking-close"
                id="closeCourseBooking"
                aria-label="Close">

            <i class="fas fa-times"></i>

        </button>

        <div class="booking-form-header">

            <div class="booking-form-icon">
                <i class="fas fa-user-edit"></i>
            </div>

            <span data-en="START YOUR LEARNING JOURNEY"
                  data-ar="ابدأ رحلتك التعليمية"
                  data-zh="开启你的学习旅程">
                START YOUR LEARNING JOURNEY
            </span>

            <h2 id="bookingFormTitle"
                data-en="Course Registration"
                data-ar="التسجيل في البرنامج"
                data-zh="课程报名">
                Course Registration
            </h2>

            <p data-en="Complete the form below and our team will contact you."
               data-ar="املأ النموذج التالي وسيتواصل معك فريقنا."
               data-zh="请填写以下表格，我们的团队将与你联系。">
                Complete the form below and our team will contact you.
            </p>

        </div>

        <form id="courseBookingForm">

            <div class="booking-form-grid">

                <div class="booking-field full-width">

                    <label for="bookingFullName"
                           data-en="Full Name *"
                           data-ar="الاسم بالكامل *"
                           data-zh="姓名 *">
                        Full Name *
                    </label>

                    <input type="text"
                           id="bookingFullName"
                           name="fullName"
                           placeholder="Enter your full name"
                           data-en-placeholder="Enter your full name"
                           data-ar-placeholder="أدخل اسمك بالكامل"
                           data-zh-placeholder="请输入姓名"
                           autocomplete="name"
                           required>

                </div>

                <div class="booking-field">

                    <label data-en="Gender *"
                           data-ar="النوع *"
                           data-zh="性别 *">
                        Gender *
                    </label>

                    <div class="booking-radio-group">

                        <label class="booking-radio">
                            <input type="radio" name="gender" value="Male" required>
                            <span data-en="Male" data-ar="ذكر" data-zh="男">Male</span>
                        </label>

                        <label class="booking-radio">
                            <input type="radio" name="gender" value="Female">
                            <span data-en="Female" data-ar="أنثى" data-zh="女">Female</span>
                        </label>

                    </div>

                </div>

                <div class="booking-field">

                    <label for="bookingPhone"
                           data-en="WhatsApp Number *"
                           data-ar="رقم الواتساب *"
                           data-zh="WhatsApp号码 *">
                        WhatsApp Number *
                    </label>

                    <input type="tel"
                           id="bookingPhone"
                           name="phone"
                           placeholder="+20 1XX XXX XXXX"
                           data-en-placeholder="Include country code, e.g. +20 1XX XXX XXXX"
                           data-ar-placeholder="أدخل رمز الدولة ورقم الهاتف"
                           data-zh-placeholder="请输入国家代码和电话号码"
                           autocomplete="tel"
                           pattern="^\+[1-9]\d{7,14}$"
                           required>

                    <small class="booking-field-hint"
                           data-en="Include your country code, e.g. +20"
                           data-ar="أدخل رمز الدولة، مثال: +20"
                           data-zh="请填写国家代码，例如：+20">
                        Include your country code, e.g. +20
                    </small>

                </div>

                <div class="booking-field full-width">

                    <label for="bookingCourse"
                           data-en="Required Course *"
                           data-ar="البرنامج المطلوب *"
                           data-zh="所需课程 *">
                        Required Course *
                    </label>

                    <select id="bookingCourse" name="course" required>

                        <option value=""
                                data-en="Select a course"
                                data-ar="اختر البرنامج"
                                data-zh="请选择课程">
                            Select a course
                        </option>

                        <option value="Egyptian Arabic"
                                data-en="Egyptian Arabic"
                                data-ar="العامية المصرية"
                                data-zh="埃及阿拉伯语">
                            Egyptian Arabic
                        </option>

                        <option value="Modern Standard Arabic (Fusha)"
                                data-en="Modern Standard Arabic (Fusha)"
                                data-ar="اللغة العربية الفصحى"
                                data-zh="现代标准阿拉伯语（Fusha）">
                            Modern Standard Arabic (Fusha)
                        </option>

                        <option value="Quran Recitation"
                                data-en="Quran Recitation"
                                data-ar="تلاوة القرآن الكريم"
                                data-zh="古兰经诵读">
                            Quran Recitation
                        </option>

                        <option value="Tajweed"
                                data-en="Tajweed"
                                data-ar="التجويد"
                                data-zh="诵读规则（Tajweed）">
                            Tajweed
                        </option>

                        <option value="Arabic for Kids"
                                data-en="Arabic for Kids"
                                data-ar="اللغة العربية للأطفال"
                                data-zh="儿童阿拉伯语">
                            Arabic for Kids
                        </option>

                        <option value="Other"
                                data-en="Other"
                                data-ar="أخرى"
                                data-zh="其他">
                            Other
                        </option>

                    </select>

                </div>

                <div class="booking-field full-width"
                     id="otherCourseField"
                     hidden>

                    <label for="bookingOtherCourse"
                           data-en="Please Specify the Course"
                           data-ar="يرجى تحديد البرنامج"
                           data-zh="请注明课程">
                        Please Specify the Course
                    </label>

                    <input type="text"
                           id="bookingOtherCourse"
                           name="otherCourse"
                           placeholder="Enter course name"
                           data-en-placeholder="Enter course name"
                           data-ar-placeholder="اكتب اسم البرنامج"
                           data-zh-placeholder="请输入课程名称">

                </div>

                <div class="booking-field">

                    <label for="bookingLevel"
                           data-en="Current Level *"
                           data-ar="المستوى الحالي *"
                           data-zh="当前水平 *">
                        Current Level *
                    </label>

                    <select id="bookingLevel" name="level" required>

                        <option value=""
                                data-en="Select your level"
                                data-ar="اختر مستواك"
                                data-zh="请选择水平">
                            Select your level
                        </option>

                        <option value="Beginner"
                                data-en="Beginner"
                                data-ar="مبتدئ"
                                data-zh="初级">
                            Beginner
                        </option>

                        <option value="Intermediate"
                                data-en="Intermediate"
                                data-ar="متوسط"
                                data-zh="中级">
                            Intermediate
                        </option>

                        <option value="Advanced"
                                data-en="Advanced"
                                data-ar="متقدم"
                                data-zh="高级">
                            Advanced
                        </option>

                    </select>

                </div>

                <div class="booking-field">

                    <label for="bookingNationality"
                           data-en="Nationality *"
                           data-ar="الجنسية *"
                           data-zh="国籍 *">
                        Nationality *
                    </label>

                    <input type="text"
                           id="bookingNationality"
                           name="nationality"
                           placeholder="Your nationality"
                           data-en-placeholder="Your nationality"
                           data-ar-placeholder="أدخل جنسيتك"
                           data-zh-placeholder="请输入国籍"
                           required>

                </div>

                <div class="booking-field">

                    <label for="bookingCity"
                           data-en="City of Residence *"
                           data-ar="مدينة الإقامة *"
                           data-zh="居住城市 *">
                        City of Residence *
                    </label>

                    <input type="text"
                           id="bookingCity"
                           name="city"
                           placeholder="Your city"
                           data-en-placeholder="Your city"
                           data-ar-placeholder="أدخل مدينة إقامتك"
                           data-zh-placeholder="请输入居住城市"
                           required>

                </div>

                <div class="booking-field">

                    <label for="bookingAge"
                           data-en="Age *"
                           data-ar="العمر *"
                           data-zh="年龄 *">
                        Age *
                    </label>

                    <input type="number"
                           id="bookingAge"
                           name="age"
                           min="3"
                           max="100"
                           placeholder="Your age"
                           data-en-placeholder="Your age"
                           data-ar-placeholder="أدخل عمرك"
                           data-zh-placeholder="请输入年龄"
                           required>

                </div>

                <div class="booking-field full-width">

                    <label data-en="Preferred Language for Communication *"
                           data-ar="لغة التواصل المفضلة *"
                           data-zh="首选沟通语言 *">
                        Preferred Language for Communication *
                    </label>

                    <div class="booking-radio-group">

                        <label class="booking-radio">
                            <input type="radio"
                                   name="communication"
                                   value="Arabic"
                                   required>

                            <span data-en="Arabic" data-ar="العربية" data-zh="阿拉伯语">
                                Arabic
                            </span>
                        </label>

                        <label class="booking-radio">
                            <input type="radio"
                                   name="communication"
                                   value="English">

                            <span data-en="English" data-ar="الإنجليزية" data-zh="英语">
                                English
                            </span>
                        </label>

                    </div>

                </div>

                <div class="booking-field full-width">

                    <label data-en="Preferred Learning Mode *"
                           data-ar="طريقة التعلم المفضلة *"
                           data-zh="首选学习方式 *">
                        Preferred Learning Mode *
                    </label>

                    <div class="booking-radio-group">

                        <label class="booking-radio">
                            <input type="radio"
                                   name="learningMode"
                                   value="Online"
                                   required>

                            <span data-en="Online" data-ar="عن بُعد" data-zh="线上">
                                Online
                            </span>
                        </label>

                        <label class="booking-radio">
                            <input type="radio"
                                   name="learningMode"
                                   value="Face to Face">

                            <span data-en="Face to Face" data-ar="وجهاً لوجه" data-zh="面对面">
                                Face to Face
                            </span>
                        </label>

                        <label class="booking-radio">
                            <input type="radio"
                                   name="learningMode"
                                   value="Both are OK">

                            <span data-en="Both are OK" data-ar="كلاهما مناسب" data-zh="两种方式都可以">
                                Both are OK
                            </span>
                        </label>

                    </div>

                </div>

                <div class="booking-field full-width">

                    <label for="bookingObjectives"
                           data-en="Main Learning Objectives *"
                           data-ar="أهداف التعلم الرئيسية *"
                           data-zh="主要学习目标 *">
                        Main Learning Objectives *
                    </label>

                    <textarea id="bookingObjectives"
                              name="objectives"
                              rows="4"
                              placeholder="Tell us what you would like to achieve..."
                              data-en-placeholder="Tell us what you would like to achieve..."
                              data-ar-placeholder="أخبرنا بما ترغب في تحقيقه من خلال البرنامج..."
                              data-zh-placeholder="请告诉我们你希望通过课程实现什么目标..."
                              required></textarea>

                </div>

            </div>

            <div class="booking-form-footer">

                <p data-en="Your information will be sent to our team through WhatsApp."
                   data-ar="سيتم إرسال بياناتك إلى فريقنا عبر واتساب."
                   data-zh="你的信息将通过 WhatsApp 发送给我们的团队。">
                    Your information will be sent to our team through WhatsApp.
                </p>

                <button type="submit" class="booking-submit-btn">

                    <i class="fab fa-whatsapp"></i>

                    <span data-en="Submit Registration"
                          data-ar="إرسال طلب التسجيل"
                          data-zh="提交报名">
                        Submit Registration
                    </span>

                </button>

            </div>

        </form>

    </div>

</div>
  </main>

 @include('frontend.partials.Footer')



<div class="event-registration-modal" id="eventRegistrationModal" aria-hidden="true">

    <div class="event-registration-backdrop" id="eventRegistrationBackdrop"></div>

    <div class="event-registration-dialog"
         role="dialog"
         aria-modal="true"
         aria-labelledby="eventRegistrationTitle">

        <button type="button"
                class="event-registration-close"
                id="closeEventRegistration"
                aria-label="Close">
            <i class="fas fa-times"></i>
        </button>

        <div class="booking-form-header">

            <div class="booking-form-icon">
                <i class="fas fa-calendar-check"></i>
            </div>

            <span data-en="JOIN OUR EVENT"
                  data-ar="انضم إلى فعاليتنا"
                  data-zh="参加我们的活动">
                JOIN OUR EVENT
            </span>

            <h2 id="eventRegistrationTitle"
                data-en="Event Registration"
                data-ar="التسجيل في الفعالية"
                data-zh="活动报名">
                Event Registration
            </h2>

            <p data-en="Complete the form below and our team will contact you."
               data-ar="املأ النموذج التالي وسيتواصل معك فريقنا."
               data-zh="请填写以下表格，我们的团队将与你联系。">
                Complete the form below and our team will contact you.
            </p>

        </div>

        <div id="successMessage" class="success-message" style="display: none;">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 data-en="Registration Successful!"
               data-ar="تم التسجيل بنجاح!"
               data-zh="报名成功!">
                Registration Successful!
            </h3>
            <p data-en="Your registration has been submitted successfully. WhatsApp has been opened to send your details to our team."
               data-ar="تم إرسال طلب التسجيل بنجاح. تم فتح واتساب لإرسال بياناتك إلى فريقنا."
               data-zh="您的报名已成功提交。WhatsApp已打开以将您的详细信息发送给我们的团队。">
                Your registration has been submitted successfully. WhatsApp has been opened to send your details to our team.
            </p>
            <button type="button" class="success-close-btn" id="closeSuccessMessage">
                <span data-en="Close"
                      data-ar="إغلاق"
                      data-zh="关闭">
                    Close
                </span>
            </button>
        </div>

        <form id="eventRegistrationForm">
            @csrf

            <div class="booking-form-grid">

                <div class="booking-field full-width">
                    <label for="eventFullName"
                           data-en="Full Name *"
                           data-ar="الاسم بالكامل *"
                           data-zh="姓名 *">
                        Full Name *
                    </label>

                    <input type="text"
                           id="eventFullName"
                           name="fullName"
                           placeholder="Enter your full name"
                           data-en-placeholder="Enter your full name"
                           data-ar-placeholder="أدخل اسمك بالكامل"
                           data-zh-placeholder="请输入姓名"
                           autocomplete="name"
                           required>
                </div>

                <div class="booking-field full-width">
                    <label for="eventPhone"
                           data-en="WhatsApp Number *"
                           data-ar="رقم الواتساب *"
                           data-zh="WhatsApp号码 *">
                        WhatsApp Number *
                    </label>

                    <input type="tel"
                           id="eventPhone"
                           name="phone"
                           placeholder="+20 1XX XXX XXXX"
                           data-en-placeholder="Include country code, e.g. +20 1XX XXX XXXX"
                           data-ar-placeholder="أدخل رمز الدولة ورقم الهاتف"
                           data-zh-placeholder="请输入国家代码和电话号码"
                           pattern="^\+[1-9]\d{7,14}$"
                           autocomplete="tel"
                           required>

                    <small class="booking-field-hint"
                           data-en="Include your country code, e.g. +20"
                           data-ar="أدخل رمز الدولة، مثال: +20"
                           data-zh="请填写国家代码，例如：+20">
                        Include your country code, e.g. +20
                    </small>
                </div>

                <div class="booking-field">
                    <label for="eventParticipants"
                           data-en="Number of Participants *"
                           data-ar="عدد المشاركين *"
                           data-zh="参加人数 *">
                        Number of Participants *
                    </label>

                    <input type="number"
                           id="eventParticipants"
                           name="participants"
                           min="1"
                           max="20"
                           value="1"
                           required>
                </div>

                <div class="booking-field">
                    <label for="eventNationality"
                           data-en="Nationality"
                           data-ar="الجنسية"
                           data-zh="国籍">
                        Nationality
                    </label>

                    <input type="text"
                           id="eventNationality"
                           name="nationality"
                           placeholder="Your nationality"
                           data-en-placeholder="Your nationality"
                           data-ar-placeholder="أدخل جنسيتك"
                           data-zh-placeholder="请输入国籍">
                </div>

                <div class="booking-field full-width">
                    <label for="eventNotes"
                           data-en="Additional Notes"
                           data-ar="ملاحظات إضافية"
                           data-zh="其他备注">
                        Additional Notes
                    </label>

                    <textarea id="eventNotes"
                              name="notes"
                              rows="4"
                              placeholder="Any questions or special requests?"
                              data-en-placeholder="Any questions or special requests?"
                              data-ar-placeholder="هل لديك أي استفسارات أو طلبات خاصة؟"
                              data-zh-placeholder="你有任何问题或特殊要求吗？"></textarea>
                </div>

            </div>

            <div class="booking-form-footer">

                <p data-en="Your registration details will be sent to our team through WhatsApp."
                   data-ar="سيتم إرسال بيانات التسجيل إلى فريقنا عبر واتساب."
                   data-zh="你的报名信息将通过 WhatsApp 发送给我们的团队。">
                    Your registration details will be sent to our team through WhatsApp.
                </p>

                <button type="submit" class="booking-submit-btn">
                    <i class="fab fa-whatsapp"></i>

                    <span data-en="Submit Registration"
                          data-ar="إرسال طلب التسجيل"
                          data-zh="提交报名">
                        Submit Registration
                    </span>
                </button>

            </div>

        </form>

    </div>

</div>


    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        document.getElementById('eventRegistrationForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const submitBtn = form.querySelector('.booking-submit-btn');
            const originalBtnText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';

            fetch('{{ route('frontend.event.register', ['event' => $event->slug]) }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw data;
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    const fullName = document.getElementById('eventFullName').value;
                    const phone = document.getElementById('eventPhone').value;
                    const participants = document.getElementById('eventParticipants').value;
                    const nationality = document.getElementById('eventNationality').value;
                    const notes = document.getElementById('eventNotes').value;

                    const message = `*تسجيل جديد في فعالية*\n\n` +
                        `📌 *الفعالية*: {{ $event->title }}\n` +
                        `👤 *الاسم*: ${fullName}\n` +
                        `📱 *رقم الواتساب*: ${phone}\n` +
                        `👥 *عدد المشاركين*: ${participants}\n` +
                        `🌍 *الجنسية*: ${nationality || 'غير محدد'}\n` +
                        `📝 *ملاحظات*: ${notes || 'لا توجد ملاحظات'}`;

                    const whatsappNumber = '{{ $siteSetting?->whatsappLinkNumber() ?? '201130947464' }}';
                    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;

                    window.open(whatsappUrl, '_blank');

                    form.style.display = 'none';
                    document.getElementById('successMessage').style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (error.errors) {
                    let errorMessage = 'يرجى تصحيح الأخطاء التالية:\n';
                    for (const field in error.errors) {
                        errorMessage += `- ${error.errors[field][0]}\n`;
                    }
                    alert(errorMessage);
                } else {
                    alert('حدث خطأ في الاتصال. يرجى المحاولة مرة أخرى.');
                }
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            });
        });

        document.getElementById('closeSuccessMessage').addEventListener('click', function() {
            document.getElementById('successMessage').style.display = 'none';
            document.getElementById('eventRegistrationForm').style.display = 'block';
            document.getElementById('eventRegistrationForm').reset();
        });
    </script>

  </body>
</html>
