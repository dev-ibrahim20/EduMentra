<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">



<title>{{ $course->program->name }} | {{ $course->course_instructor }} | EduMentra</title>

<meta name="description"
      content="{{ \Illuminate\Support\Str::limit($course->second_description, 160) }}">

<meta name="robots" content="index, follow">

<link rel="canonical"
      href="{{ route('frontend.course.show', ['course' => $course->id]) }}">


<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="EduMentra">

<meta property="og:title"
      content="{{ $course->program->name }} | {{ $course->course_instructor }} | EduMentra">

<meta property="og:description"
      content="{{ \Illuminate\Support\Str::limit($course->second_description, 160) }}">

<meta property="og:url"
      content="{{ route('frontend.course.show', ['course' => $course->id]) }}">

<meta property="og:image"
      content="{{ $course->program->picture ? asset('storage/'.$course->program->picture) : asset('images/logo.png') }}">

<meta property="og:image:alt"
      content="{{ $course->course_instructor }}">

<meta property="og:locale" content="en_US">


<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">

<meta name="twitter:title"
      content="{{ $course->program->name }} | EduMentra">

<meta name="twitter:description"
      content="{{ \Illuminate\Support\Str::limit($course->second_description, 160) }}">

<meta name="twitter:image"
      content="{{ $course->program->picture ? asset('storage/'.$course->program->picture) : Vite::asset('resources/images/program-1.jpg') }}">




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
  "url": "https://YOUR-DOMAIN.com/egyptian-arabic.html",
  "inLanguage": "en",
  "provider": {
    "@type": "EducationalOrganization",
    "name": "EduMentra Learning Centre",
    "url": "https://YOUR-DOMAIN.com/"
  }
}
</script>


  </head>

  <body>

    @include('frontend.partials.Navbar')

  <main>



@php
    $coursePicture = $course->program->picture
        ? asset('storage/'.$course->program->picture)
        : Vite::asset('resources/images/program-1.jpg');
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
                         alt="{{ $course->program->name }}"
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

                    <h1 {{ $course->program->translationAttributes('name') }}>{{ $course->program->name }}</h1>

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


                @if(! empty($course->features))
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
                            <strong>{{ $course->durationLabel() }}</strong>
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

                     <div class="course-info-item course-price-item">
                        <span class="course-info-icon">
                            <i class="fas fa-tag" aria-hidden="true"></i>
                        </span>
                        <div>
                            <small data-en="Course Price" data-ar="سعر الدورة" data-zh="课程价格">Course Price</small>
                            <strong class="course-price">${{ $course->priceLabel() }}</strong>
                        </div>
                    </div>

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
              data-course-name="{{ $course->program->name }} — {{ $course->course_instructor }}"
              data-whatsapp-number="{{ $siteSetting?->whatsapp_number }}">
            @csrf

            <div class="booking-form-grid">

                <div class="booking-field full-width">
                    <label for="bookingCourseName" data-en="Selected Course" data-ar="الدورة المختارة" data-zh="所选课程">Selected Course</label>
                    <input type="text" id="bookingCourseName" value="{{ $course->program->name }} — {{ $course->course_instructor }}" readonly>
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
                            <span data-en="Both" data-ar="كلاهما" data-zh="两者皆可">Both</span>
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
            const whatsappNumber = @json($siteSetting?->whatsapp_number ?: '201130947464');
            const courseName = @json($course->program->name.' — '.$course->course_instructor);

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

            const updatePlaceholders = () => {
                const lang = currentLanguage();

                form.querySelectorAll('[data-en-placeholder]').forEach(input => {
                    const placeholder = input.getAttribute(`data-${lang}-placeholder`);

                    if (placeholder) {
                        input.placeholder = placeholder;
                    }
                });
            };

            updatePlaceholders();
            new MutationObserver(updatePlaceholders).observe(document.documentElement, {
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
                    return field.options[field.selectedIndex]?.text.trim() || '';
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
