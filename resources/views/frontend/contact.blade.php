<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">



<title>Contact EduMentra | Arabic Learning Enquiries</title>

<meta name="description"
      content="Contact EduMentra to enquire about online Arabic courses and in-person Arabic classes in Cairo. Get guidance on Arabic learning paths, course options and your next steps.">

<meta name="robots" content="index, follow">

<link rel="canonical"
      href="{{ url()->current() }}">

<meta property="og:type" content="website">
<meta property="og:title"
      content="Contact EduMentra | Arabic Learning Enquiries">
<meta property="og:description"
      content="Get in touch with EduMentra about online Arabic learning, in-person classes in Cairo, and Arabic course options.">
<meta property="og:url"
      content="{{ url()->current() }}">
<meta property="og:image"
      content="{{ Vite::asset('resources/images/logo.png') }}">
<meta property="og:image:alt"
      content="Contact EduMentra Learning Centre">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title"
      content="Contact EduMentra | Arabic Learning Enquiries">
<meta name="twitter:description"
      content="Contact EduMentra to explore Arabic learning programmes and course options.">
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




<script type="application/ld+json">
{
    "@@context": "https://schema.org",
  "@type": "EducationalOrganization",
  "name": "EduMentra Learning Centre",
  "description": "EduMentra is an education and training centre in Cairo, Egypt, specialising in Arabic language education for non-native speakers.",
  "url": {!! json_encode(url('/'), JSON_UNESCAPED_SLASHES) !!},
  "logo": {!! json_encode(Vite::asset('resources/images/logo.png'), JSON_UNESCAPED_SLASHES) !!},
  "telephone": {!! json_encode($siteSetting?->phone ?? '+201130947464', JSON_UNESCAPED_UNICODE) !!},
  "email": {!! json_encode($siteSetting?->gmail ?? 'info@edumentra.org', JSON_UNESCAPED_UNICODE) !!},
  "address": {
    "@type": "PostalAddress",
    "streetAddress": {!! json_encode($siteSetting?->address ?? '16 Obour Buildings, Salah Salem Street, Floor 6', JSON_UNESCAPED_UNICODE) !!},
    "addressLocality": "Cairo",
    "addressCountry": "EG"
  }
}
</script>

</head>

  <body>

   @include('frontend.partials.Navbar')

  <main>





<section class="contact-hero" id="contactHero"
         aria-labelledby="contactHeroTitle">

    <div class="contact-hero-bg" aria-hidden="true"></div>
    <div class="contact-hero-overlay" aria-hidden="true"></div>

    <div class="container">
        <div class="contact-hero-content">

            {{-- <nav class="contact-breadcrumb"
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
                      data-en="Contact Us"
                      data-ar="تواصل معنا"
                      data-zh="联系我们">
                    Contact Us
                </span>

            </nav> --}}


            <div class="contact-hero-eyebrow">

                <span aria-hidden="true"></span>

                <p data-en="LET'S TALK ABOUT YOUR LEARNING GOALS"
                   data-ar="لنتحدث عن أهدافك التعليمية"
                   data-zh="让我们聊聊您的学习目标">
                    LET'S TALK ABOUT YOUR LEARNING GOALS
                </p>

                <span aria-hidden="true"></span>

            </div>


            <h1 id="contactHeroTitle"
                data-en="Let's Connect and <span>Start Your Journey</span>"
                data-ar="لنتواصل معًا و<span>نبدأ رحلتك التعليمية</span>"
                data-zh="联系我们，<span>开启您的学习之旅</span>">

                Let's Connect and
                <span>Start Your Journey</span>

            </h1>


            <p class="contact-hero-description"
               data-en="Looking for Arabic courses in Cairo or online learning opportunities? Contact EduMentra to ask about our programmes, discuss your learning goals, and get guidance on choosing the right learning path."
               data-ar="هل تبحث عن دورات لتعلم اللغة العربية في القاهرة أو عن فرص للتعلم عبر الإنترنت؟ تواصل مع إديو منترا للاستفسار عن برامجنا ومناقشة أهدافك التعليمية والحصول على المساعدة في اختيار المسار المناسب لك."
               data-zh="您是否正在寻找开罗的阿拉伯语课程或在线学习机会？欢迎联系 EduMentra，了解我们的课程项目、交流您的学习目标，并获得选择合适学习路径的指导。">

                Looking for Arabic courses in Cairo or online learning opportunities? Contact EduMentra to ask about our programmes, discuss your learning goals, and get guidance on choosing the right learning path.

            </p>


            <a href="#contact"
               class="contact-hero-btn">

                <span data-en="Talk to Our Team"
                      data-ar="تحدث مع فريقنا"
                      data-zh="联系我们的团队">
                    Talk to Our Team
                </span>

                <i class="fas fa-arrow-right"
                   aria-hidden="true"></i>

            </a>

        </div>
    </div>


    <div class="contact-hero-bottom">

        <span data-en="EDUMENTRA • CAIRO, EGYPT"
              data-ar="إديو منترا • القاهرة، مصر"
              data-zh="EDUMENTRA • 埃及开罗">
            EDUMENTRA • CAIRO, EGYPT
        </span>

        <div aria-hidden="true"></div>

        <span data-en="YOUR LEARNING JOURNEY STARTS WITH A CONVERSATION"
              data-ar="رحلتك التعليمية تبدأ بخطوة تواصل"
              data-zh="您的学习之旅始于一次交流">
            YOUR LEARNING JOURNEY STARTS WITH A CONVERSATION
        </span>

    </div>

</section>


<section class="contact-section" id="contact" aria-labelledby="contactSectionTitle">

    <div class="container">

        <div class="contact-card">

             <div class="contact-info-panel">

                <div class="contact-info-overlay" aria-hidden="true"></div>

                <div class="contact-info-content">

                    <a href="{{ route('home') }}"
                       class="contact-logo"
                       aria-label="EduMentra Home">

                        <img src="{{ Vite::asset('resources/images/logo-2.png') }}"
                             alt="EduMentra Learning Centre"
                             width="180"
                             height="60">

                    </a>

                    <div class="contact-info-heading">

                        <span data-en="CONTACT INFORMATION"
                              data-ar="معلومات التواصل"
                              data-zh="联系信息">
                            CONTACT INFORMATION
                        </span>

                        <h2 id="contactSectionTitle"
                            data-en="Let's Discuss Your <strong>Arabic Learning Goals.</strong>"
                            data-ar="لنتحدث عن <strong>أهدافك في تعلم العربية.</strong>"
                            data-zh="让我们聊聊您的<strong>阿拉伯语学习目标。</strong>">
                            Let's Discuss Your <strong>Arabic Learning Goals.</strong>
                        </h2>

                        <p data-en="Whether you are interested in learning Arabic online or attending in-person classes in Cairo, our team can help you explore the right learning path."
                           data-ar="سواء كنت ترغب في تعلم العربية أونلاين أو حضور دروس وجهاً لوجه في القاهرة، يمكن لفريقنا مساعدتك في اختيار المسار التعليمي المناسب."
                           data-zh="无论您希望在线学习阿拉伯语，还是参加开罗的线下课程，我们的团队都可以帮助您了解适合的学习路径。">
                            Whether you are interested in learning Arabic online or attending in-person classes in Cairo, our team can help you explore the right learning path.
                        </p>

                    </div>


                     <div class="contact-details">

                         <a href="https://wa.me/{{ $siteSetting?->whatsappLinkNumber() ?? '201130947464' }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="contact-detail-item"
                           aria-label="Contact EduMentra on WhatsApp">

                            <div class="contact-detail-icon">
                                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            </div>

                            <div>

                                <span data-en="WHATSAPP"
                                      data-ar="واتساب"
                                      data-zh="WhatsApp">
                                    WHATSAPP
                                </span>

                                <strong>{{ $siteSetting?->whatsapp_number ?? '+20 113 094 7464' }}</strong>

                            </div>

                            <i class="fas fa-arrow-up-right-from-square contact-detail-arrow"
                               aria-hidden="true"></i>

                        </a>


                         <a href="tel:{{ preg_replace('/[^\d+]+/', '', $siteSetting?->phone ?? '+201130947464') }}"
                           class="contact-detail-item"
                           aria-label="Call EduMentra">

                            <div class="contact-detail-icon">
                                <i class="fas fa-phone" aria-hidden="true"></i>
                            </div>

                            <div>

                                <span data-en="PHONE NUMBER"
                                      data-ar="رقم الهاتف"
                                      data-zh="联系电话">
                                    PHONE NUMBER
                                </span>

                                <strong>{{ $siteSetting?->phone ?? '+20 113 094 7464' }}</strong>

                            </div>

                            <i class="fas fa-arrow-up-right-from-square contact-detail-arrow"
                               aria-hidden="true"></i>

                        </a>


                         <div class="contact-detail-item contact-address">

                            <div class="contact-detail-icon">
                                <i class="fas fa-location-dot" aria-hidden="true"></i>
                            </div>

                            <div>

                                <span data-en="OUR LOCATION"
                                      data-ar="موقعنا"
                                      data-zh="地址">
                                    OUR LOCATION
                                </span>


                                <strong @if ($siteSetting) {{ $siteSetting->translationAttributes('address') }} @endif>{{ $siteSetting?->address ?? '16 Obour Buildings, Salah Salem Street, Floor 6, Cairo, Egypt' }}</strong>

                            </div>

                        </div>

                    </div>


                     <div class="contact-chat">

                        <div class="contact-chat-header">

                            <div class="contact-chat-avatar">
                                <i class="fas fa-comments" aria-hidden="true"></i>
                            </div>

                            <div>

                                <strong data-en="Let's Talk About Your Goals"
                                        data-ar="لنتحدث عن أهدافك"
                                        data-zh="聊聊您的学习目标">
                                    Let's Talk About Your Goals
                                </strong>

                                <span data-en="We're happy to hear from you"
                                      data-ar="يسعدنا استقبال استفساراتك"
                                      data-zh="欢迎向我们咨询">
                                    We're happy to hear from you
                                </span>

                            </div>

                        </div>


                        <div class="contact-chat-messages">

                            <div class="chat-bubble chat-bubble-received"
                                 data-en="Hello! I'm interested in Arabic courses. Could you help me choose the right programme?"
                                 data-ar="مرحباً! أنا مهتم بدورات اللغة العربية. هل يمكنكم مساعدتي في اختيار البرنامج المناسب؟"
                                 data-zh="您好！我对阿拉伯语课程感兴趣。您能帮我选择合适的课程吗？">
                                Hello! I'm interested in Arabic courses. Could you help me choose the right programme?
                            </div>

                            <div class="chat-bubble chat-bubble-sent"
                                 data-en="Of course! Tell us about your learning goals and we can help you explore the available options."
                                 data-ar="بالتأكيد! أخبرنا عن أهدافك التعليمية وسنساعدك في التعرف على الخيارات المتاحة."
                                 data-zh="当然可以！请告诉我们您的学习目标，我们将帮助您了解合适的课程选择。">
                                Of course! Tell us about your learning goals and we can help you explore the available options.
                            </div>

                        </div>


                        <a href="https://wa.me/{{ $siteSetting?->whatsappLinkNumber() ?? '201130947464' }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="contact-chat-link">

                            <span data-en="Ask Us on WhatsApp"
                                  data-ar="استفسر عبر واتساب"
                                  data-zh="通过 WhatsApp 咨询">
                                Ask Us on WhatsApp
                            </span>

                            <i class="fab fa-whatsapp" aria-hidden="true"></i>

                        </a>

                    </div>

                </div>

            </div>


             <div class="contact-form-panel">

                <div class="contact-form-heading">

                    <div class="contact-form-eyebrow">

                        <span aria-hidden="true"></span>

                        <p data-en="SEND US AN ENQUIRY"
                           data-ar="أرسل استفسارك"
                           data-zh="向我们发送咨询">
                            SEND US AN ENQUIRY
                        </p>

                    </div>


                    <h2 data-en="Let's Find Your <span>Arabic Learning Path</span>"
                        data-ar="لنكتشف <span>مسارك لتعلم العربية</span>"
                        data-zh="一起找到您的<span>阿拉伯语学习路径</span>">
                        Let's Find Your <span>Arabic Learning Path</span>
                    </h2>


                    <p data-en="Tell us what you would like to learn, your current level and how you prefer to study. Our team can help you explore a suitable programme."
                       data-ar="أخبرنا بما ترغب في تعلمه ومستواك الحالي وطريقة التعلم التي تفضلها، وسيساعدك فريقنا في التعرف على البرنامج المناسب."
                       data-zh="请告诉我们您想学习的内容、目前的水平以及偏好的学习方式，我们的团队将帮助您了解合适的课程。">
                        Tell us what you would like to learn, your current level and how you prefer to study. Our team can help you explore a suitable programme.
                    </p>

                </div>


                 <form class="contact-form"
                      id="contactEnquiryForm"
                      method="POST"
                      action="{{ route('frontend.contact.store') }}">
                     @csrf

                     <div class="form-group">

                        <label for="contactName"
                               data-en="Full Name"
                               data-ar="الاسم بالكامل"
                               data-zh="姓名">
                            Full Name
                        </label>

                        <div class="form-input-wrap">

                            <i class="far fa-user" aria-hidden="true"></i>

                            <input type="text"
                                   id="contactName"
                                   name="name"
                                   autocomplete="name"
                                   placeholder="Enter your full name"
                                   data-placeholder-en="Enter your full name"
                                   data-placeholder-ar="أدخل اسمك بالكامل"
                                   data-placeholder-zh="请输入您的姓名"
                                   required>

                        </div>

                    </div>


                     <div class="form-row">

                         <div class="form-group">

                            <label for="contactEmail"
                                   data-en="Email Address"
                                   data-ar="البريد الإلكتروني"
                                   data-zh="电子邮箱">
                                Email Address
                            </label>

                            <div class="form-input-wrap">

                                <i class="far fa-envelope" aria-hidden="true"></i>

                                <input type="email"
                                       id="contactEmail"
                                       name="email"
                                       autocomplete="email"
                                       placeholder="Your email address"
                                       data-placeholder-en="Your email address"
                                       data-placeholder-ar="أدخل بريدك الإلكتروني"
                                       data-placeholder-zh="请输入您的电子邮箱"
                                       required>

                            </div>

                        </div>


                         <div class="form-group">

                            <label for="contactPhone"
                                   data-en="Phone Number"
                                   data-ar="رقم الهاتف"
                                   data-zh="电话号码">
                                Phone Number
                            </label>

                            <div class="form-input-wrap">

                                <i class="fas fa-phone" aria-hidden="true"></i>

                                <input type="tel"
                                       id="contactPhone"
                                       name="phone"
                                       autocomplete="tel"
                                       placeholder="Your phone number"
                                       data-placeholder-en="Your phone number"
                                       data-placeholder-ar="أدخل رقم هاتفك"
                                       data-placeholder-zh="请输入您的电话号码"
                                       required>

                            </div>

                        </div>

                    </div>


                     <div class="form-group">

                        <label for="contactInterest"
                               data-en="What Are You Interested In?"
                               data-ar="ما المجال الذي تهتم بتعلمه؟"
                               data-zh="您对哪类课程感兴趣？">
                            What Are You Interested In?
                        </label>

                        <div class="form-input-wrap">

                            <i class="fas fa-book-open" aria-hidden="true"></i>

                            <select id="contactInterest"
                                    name="course_id"
                                    required>

                                <option value=""
                                        selected
                                        disabled
                                        data-en="Select a learning path"
                                        data-ar="اختر المسار التعليمي"
                                        data-zh="请选择学习路径">
                                    Select a learning path
                                </option>

                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" {{ $course->program->translationAttributes('name') }}>
                                        {{ $course->program->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                    </div>


                     <div class="form-group">

                        <label for="contactMode"
                               data-en="Preferred Learning Mode"
                               data-ar="طريقة التعلم المفضلة"
                               data-zh="偏好的学习方式">
                            Preferred Learning Mode
                        </label>

                        <div class="form-input-wrap">

                            <i class="fas fa-laptop" aria-hidden="true"></i>

                            <select id="contactMode"
                                    name="learning_mode"
                                    required>

                                <option value=""
                                        selected
                                        disabled
                                        data-en="Choose your preferred mode"
                                        data-ar="اختر طريقة التعلم المفضلة"
                                        data-zh="请选择偏好的学习方式">
                                    Choose your preferred mode
                                </option>

                                <option value="online"
                                        data-en="Online Learning"
                                        data-ar="التعلم أونلاين"
                                        data-zh="在线学习">
                                    Online Learning
                                </option>

                                <option value="offline"
                                        data-en="In-person Learning in Cairo"
                                        data-ar="التعلم الحضوري في القاهرة"
                                        data-zh="开罗线下学习">
                                    In-person Learning in Cairo
                                </option>

                                <option value="hybrid"
                                        data-en="Hybrid Learning"
                                        data-ar="التعلم الهجين"
                                        data-zh="混合学习">
                                    Hybrid Learning
                                </option>

                            </select>

                        </div>

                    </div>

<div class="form-group">

    <label for="contactNationality"
           data-en="Nationality"
           data-ar="الجنسية"
           data-zh="国籍">
        Nationality
    </label>

    <div class="form-input-wrap">

        <i class="fas fa-globe" aria-hidden="true"></i>

        <input type="text"
               id="contactNationality"
               name="nationality"
               autocomplete="country-name"
               placeholder="Enter your nationality"
               data-placeholder-en="Enter your nationality"
               data-placeholder-ar="أدخل جنسيتك"
               data-placeholder-zh="请输入您的国籍"
               required>

    </div>

</div>
                     <div class="form-group">

                        <label for="contactMessage"
                               data-en="Your Message"
                               data-ar="رسالتك"
                               data-zh="您的留言">
                            Your Message
                        </label>

                        <div class="form-input-wrap textarea-wrap">

                            <i class="far fa-comment-dots" aria-hidden="true"></i>

                            <textarea id="contactMessage"
                                      name="message"
                                      rows="5"
                                      placeholder="Tell us about your learning goals or questions..."
                                      data-placeholder-en="Tell us about your learning goals or questions..."
                                      data-placeholder-ar="أخبرنا عن أهدافك التعليمية أو استفساراتك..."
                                      data-placeholder-zh="请告诉我们您的学习目标或问题..."
                                      required></textarea>

                        </div>

                    </div>


                     <button type="submit" class="contact-submit-btn">

                        <span data-en="Send Your Enquiry"
                              data-ar="إرسال استفسارك"
                              data-zh="发送咨询">
                            Send Your Enquiry
                        </span>

                        <i class="fas fa-arrow-right" aria-hidden="true"></i>

                    </button>


                     <p id="contactFormStatus" role="status" style="margin: 14px 0 0; font-weight: 700;" hidden></p>

                     <div class="contact-form-note">

                        <i class="fas fa-info-circle" aria-hidden="true"></i>

                        <span data-en="You can also contact our team directly through WhatsApp for programme enquiries."
                              data-ar="يمكنك أيضاً التواصل مباشرة مع فريقنا عبر واتساب للاستفسار عن البرامج."
                              data-zh="您也可以通过 WhatsApp 直接联系我们的团队，咨询课程信息。">
                            You can also contact our team directly through WhatsApp for programme enquiries.
                        </span>

                    </div>

                </form>

            </div>

        </div>


         <div class="location-map-wrapper mt-5 rounded-3">

            <div class="location-map">

                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3452.6163358099675!2d31.308451199999997!3d30.076530099999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14583f4c5d7fa5f9%3A0x280c3f1b1eb4651e!2z2aHZpiDYudmF2KfZitixINin2YTYudio2YjYsQ!5e0!3m2!1sar!2seg!4v1796587431655!5m2!1sar!2seg"
                    title="EduMentra Learning Centre Location in Cairo"
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen>
                </iframe>

            </div>


            <div class="map-caption">

                <div class="map-caption-icon">
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                </div>

                <div>

                    <strong>EduMentra Learning Centre</strong>

                    <span data-en="Cairo, Egypt"
                          data-ar="القاهرة، مصر"
                          data-zh="埃及开罗">
                        Cairo, Egypt
                    </span>

                </div>

                <i class="fas fa-location-arrow map-caption-arrow"
                   aria-hidden="true"></i>

            </div>

        </div>

    </div>

</section>

  </main>


 @include('frontend.partials.Footer')


    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        (() => {
            const form = document.getElementById('contactEnquiryForm');

            if (!form) {
                return;
            }

            const whatsappNumber = @json($siteSetting?->whatsappLinkNumber() ?? '201130947464');
            const submitButton = form.querySelector('.contact-submit-btn');
            const status = document.getElementById('contactFormStatus');

            const texts = {
                name: { en: 'Please enter your full name.', ar: 'اكتب اسمك بالكامل.', zh: '请输入您的姓名。' },
                email: { en: 'Please enter a valid email address.', ar: 'اكتب بريدًا إلكترونيًا صحيحًا.', zh: '请输入有效的电子邮箱。' },
                phone: { en: 'Please enter a valid phone number.', ar: 'اكتب رقم هاتف صحيحًا.', zh: '请输入有效的电话号码。' },
                course_id: { en: 'Please select a learning path.', ar: 'اختر المسار التعليمي.', zh: '请选择学习路径。' },
                learning_mode: { en: 'Please select your preferred learning mode.', ar: 'اختر طريقة التعلم المفضلة.', zh: '请选择偏好的学习方式。' },
                nationality: { en: 'Please enter your nationality.', ar: 'اكتب جنسيتك.', zh: '请输入您的国籍。' },
                message: { en: 'Message must be at least 10 characters.', ar: 'اكتب رسالة لا تقل عن 10 أحرف.', zh: '留言至少需要 10 个字符。' },
                sending: { en: 'Sending...', ar: 'جاري الإرسال...', zh: '发送中...' },
                sent: { en: 'Your enquiry has been sent. Our team will contact you soon.', ar: 'تم إرسال استفسارك بنجاح. سيتواصل معك فريقنا قريبًا.', zh: '您的咨询已发送，我们的团队会尽快与您联系。' },
                failed: { en: 'Unable to send your enquiry. Please try again.', ar: 'تعذر إرسال استفسارك. يرجى المحاولة مرة أخرى.', zh: '无法发送您的咨询，请重试。' },
            };

            const validators = {
                name: value => value.length >= 3,
                email: value => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value),
                phone: value => /^\d{7,15}$/.test(value.replace(/[\s\-().+]/g, '')),
                course_id: value => value !== '',
                learning_mode: value => value !== '',
                nationality: value => value.length >= 2,
                message: value => value.length >= 10,
            };

            const translate = key => {
                const lang = document.documentElement.lang.toLowerCase();

                return texts[key][lang.startsWith('ar') ? 'ar' : (lang.startsWith('zh') ? 'zh' : 'en')];
            };

            const fieldValue = name => form.elements[name].value.trim();
            const selectedText = name => form.elements[name].selectedOptions[0]?.textContent.trim() || '';

            const clearError = name => {
                const input = form.elements[name];

                input.classList.remove('input-error');
                input.closest('.form-group').querySelector('.form-error-message')?.remove();
            };

            const showError = name => {
                clearError(name);

                const input = form.elements[name];
                const error = document.createElement('small');

                error.className = 'form-error-message';
                error.textContent = translate(name);
                input.classList.add('input-error');
                input.closest('.form-input-wrap').insertAdjacentElement('afterend', error);
            };

            const showErrors = names => {
                names.forEach(showError);
                form.elements[names[0]].focus();
            };

            const showStatus = (key, isError = false) => {
                status.textContent = translate(key);
                status.style.color = isError ? '#b3362b' : '#1f7a4d';
                status.hidden = false;
            };

            form.noValidate = true;

            Object.keys(validators).forEach(name => {
                form.elements[name].addEventListener('input', () => clearError(name));
            });

            form.addEventListener('submit', async event => {
                event.preventDefault();
                status.hidden = true;

                const invalidFields = Object.keys(validators).filter(name => !validators[name](fieldValue(name)));

                Object.keys(validators).forEach(clearError);

                if (invalidFields.length) {
                    showErrors(invalidFields);

                    return;
                }

                const message = [
                    '*استفسار جديد من صفحة التواصل - EduMentra*',
                    '',
                    `👤 *الاسم:* ${fieldValue('name')}`,
                    `📧 *البريد الإلكتروني:* ${fieldValue('email')}`,
                    `📱 *رقم الهاتف:* ${fieldValue('phone')}`,
                    `🌍 *الجنسية:* ${fieldValue('nationality')}`,
                    `📌 *المسار التعليمي:* ${selectedText('course_id')}`,
                    `💻 *طريقة التعلم:* ${selectedText('learning_mode')}`,
                    `📝 *الرسالة:* ${fieldValue('message')}`,
                ].join('\n');

                // Open the window synchronously so pop-up blockers allow it, then point it at WhatsApp after saving.
                const whatsappWindow = window.open('', '_blank');
                const buttonLabel = submitButton.querySelector('span');

                submitButton.disabled = true;
                buttonLabel.textContent = translate('sending');

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        const data = await response.json().catch(() => ({}));
                        const rejectedFields = Object.keys(data.errors || {}).filter(name => name in validators);

                        whatsappWindow?.close();

                        if (rejectedFields.length) {
                            showErrors(rejectedFields);
                        } else {
                            showStatus('failed', true);
                        }

                        return;
                    }

                    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;

                    if (whatsappWindow) {
                        whatsappWindow.location.href = whatsappUrl;
                    } else {
                        window.location.href = whatsappUrl;
                    }

                    form.reset();
                    showStatus('sent');
                } catch (error) {
                    whatsappWindow?.close();
                    showStatus('failed', true);
                } finally {
                    submitButton.disabled = false;
                    buttonLabel.textContent = buttonLabel.getAttribute(`data-${document.documentElement.lang.slice(0, 2).toLowerCase()}`) || buttonLabel.dataset.en;
                }
            });
        })();
    </script>

  </body>
</html>
