<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>{{ $instructor->name }} | EduMentra</title>

<meta name="description"
      content="{{ $instructor->name }} — {{ $instructor->title_job }}. {{ $instructor->specialization }} at EduMentra.">

<meta name="robots" content="index, follow">

<link rel="canonical"
      href="{{ url()->current() }}">

<meta property="og:type" content="website">
<meta property="og:title"
      content="{{ $instructor->name }} | EduMentra">
<meta property="og:description"
      content="{{ $instructor->description }}">
<meta property="og:url"
      content="{{ url()->current() }}">
<meta property="og:image"
      content="{{ asset('storage/'.$instructor->picture) }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title"
      content="{{ $instructor->name }} | EduMentra">
<meta name="twitter:description"
      content="{{ $instructor->description }}">
<meta name="twitter:image"
      content="{{ asset('storage/'.$instructor->picture) }}">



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




<section class="instructors-section" id="instructors">

    <div class="container">

        <div class="instructors-heading">

            <div class="section-eyebrow">
                <span></span>
                <p data-en="MEET OUR ARABIC INSTRUCTORS"
                   data-ar="تعرّف على معلمي اللغة العربية"
                   data-zh="认识我们的阿拉伯语教师">
                    MEET OUR ARABIC INSTRUCTORS
                </p>
            </div>

            <h2 data-en="Meet the Educators Behind Your Arabic Learning Journey"
                data-ar="تعرّف على المعلمين الذين يرافقونك في رحلتك لتعلم العربية"
                data-zh="认识陪伴你开启阿拉伯语学习之旅的教育者">
                Meet the Educators Behind Your Arabic Learning Journey
            </h2>

            <p data-en="Discover the educators supporting Arabic language learning at EduMentra. Explore their teaching backgrounds, areas of expertise, qualifications, and approach to helping non-native speakers develop their Arabic skills."
               data-ar="تعرّف على المعلمين الذين يدعمون تجربة تعلم اللغة العربية في إدمينترا. اكتشف خبراتهم التعليمية وتخصصاتهم ومؤهلاتهم وأساليبهم في مساعدة الناطقين بغير العربية على تطوير مهاراتهم اللغوية."
               data-zh="了解 EduMentra 的阿拉伯语教育者，探索他们的教学背景、专业领域、资历，以及帮助非阿拉伯语母语者提升阿拉伯语能力的教学方式。">
                Discover the educators supporting Arabic language learning
                at EduMentra. Explore their teaching backgrounds, areas of
                expertise, qualifications, and approach to helping non-native
                speakers develop their Arabic skills.
            </p>

        </div>


        <div class="instructors-list">



            <article class="instructor-profile-card">

                <div class="instructor-profile-visual">

                    <div class="instructor-profile-image">
                        <img src="{{ asset('storage/'.$instructor->picture) }}"
                             alt="{{ $instructor->name }}"
                             loading="lazy"
                             decoding="async">
                    </div>

                    <div class="instructor-image-decoration"></div>

                    <div class="instructor-experience-badge">
                        <i class="fas fa-award" aria-hidden="true"></i>
                        <div>
                            <strong>{{ $instructor->experience }}+</strong>
                            <span {{ $instructor->translationAttributes('title_job') }}>{{ $instructor->title_job }}</span>
                        </div>
                    </div>

                </div>


                <div class="instructor-profile-content">

                    <div class="instructor-profile-top">

                        <div>
                            <span class="instructor-role" {{ $instructor->translationAttributes('title_job') }}>{{ $instructor->title_job }}</span>

                            <h3 {{ $instructor->translationAttributes('name') }}>{{ $instructor->name }}</h3>

                            <p class="instructor-specialization"
                               {{ $instructor->translationAttributes('specialization') }}>
                                {{ $instructor->specialization }}
                            </p>
                        </div>

                        <div class="instructor-profile-number">01</div>

                    </div>


                    <p class="instructor-bio" {{ $instructor->translationAttributes('description') }}>
                        {{ $instructor->description }}
                    </p>


                    <div class="instructor-details-grid">

                        <div class="instructor-detail-item">
                            <div class="instructor-detail-icon">
                                <i class="fas fa-graduation-cap"
                                   aria-hidden="true"></i>
                            </div>
                            <div>
                                <span data-en="Specialization"
                                      data-ar="التخصص"
                                      data-zh="专业领域">
                                    Specialization
                                </span>
                                <strong {{ $instructor->translationAttributes('specialization') }}>
                                    {{ $instructor->specialization }}
                                </strong>
                            </div>
                        </div>


                        <div class="instructor-detail-item">
                            <div class="instructor-detail-icon">
                                <i class="fas fa-globe"
                                   aria-hidden="true"></i>
                            </div>
                            <div>
                                <span data-en="Languages"
                                      data-ar="اللغات"
                                      data-zh="语言">
                                    Languages
                                </span>
                                <strong {{ $instructor->translatedListAttributes('language') }}>
                                    {{ implode(', ', $instructor->language ?? []) }}
                                </strong>
                            </div>
                        </div>


                        <div class="instructor-detail-item">
                            <div class="instructor-detail-icon">
                                <i class="fas fa-users"
                                   aria-hidden="true"></i>
                            </div>
                            <div>
                                <span data-en="Teaching Format"
                                      data-ar="نظام التدريس"
                                      data-zh="教学形式">
                                    Teaching Format
                                </span>
                                <strong>
                                    {{ match ($instructor->teacher_format) {
                                        'online' => 'أونلاين',
                                        'in_person' => 'حضوري',
                                        'hybrid' => 'هجين',
                                        default => $instructor->teacher_format,
                                    } }}
                                </strong>
                            </div>
                        </div>


                        <div class="instructor-detail-item">
                            <div class="instructor-detail-icon">
                                <i class="fas fa-book-open"
                                   aria-hidden="true"></i>
                            </div>
                            <div>
                                <span data-en="Teaching Focus"
                                      data-ar="مجال التركيز"
                                      data-zh="教学重点">
                                    Teaching Focus
                                </span>
                                @php($mainTeachingFocus = $instructor->translatedListItems('teaching_focus')[0] ?? null)
                                <strong @if ($mainTeachingFocus) {{ \App\Models\Instructor::translationDataAttributes($mainTeachingFocus) }} @endif>
                                    {{ $mainTeachingFocus['en'] ?? '' }}
                                </strong>
                            </div>
                        </div>

                    </div>



                    <div class="instructor-achievements">

                        <div class="instructor-subheading">
                            <div class="instructor-subheading-icon">
                                <i class="fas fa-trophy"
                                   aria-hidden="true"></i>
                            </div>

                            <h4 data-en="Professional Background"
                                data-ar="الخلفية المهنية"
                                data-zh="专业背景">
                                Professional Background
                            </h4>
                        </div>

                        <ul>
                            <li>
                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                <span>{{ $instructor->experience }} years of teaching experience</span>
                            </li>
                            @foreach ($instructor->translatedListItems('teaching_focus') as $teachingFocus)
                                <li>
                                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                                    <span {{ \App\Models\Instructor::translationDataAttributes($teachingFocus) }}>{{ $teachingFocus['en'] }}</span>
                                </li>
                            @endforeach
                        </ul>

                    </div>




                    <div class="instructor-certificates">

                        <div class="instructor-subheading">

                            <div class="instructor-subheading-icon">
                                <i class="fas fa-certificate"
                                   aria-hidden="true"></i>
                            </div>

                            <h4 data-en="Certificates & Qualifications"
                                data-ar="الشهادات والمؤهلات"
                                data-zh="证书与资历">
                                Certificates & Qualifications
                            </h4>

                        </div>


                        <div class="instructor-certificates-grid">
                            @forelse ($instructor->certificates as $certificate)
                                <button type="button"
                                        class="certificate-card"
                                        data-certificate="{{ asset('storage/'.$certificate->picture) }}"
                                        data-title="{{ $certificate->name }}"
                                        aria-label="View {{ $certificate->name }}">
                                    <div class="certificate-image">
                                        <img src="{{ asset('storage/'.$certificate->picture) }}"
                                             alt="{{ $certificate->name }}"
                                             loading="lazy"
                                             decoding="async">
                                        <span class="certificate-view">
                                            <i class="fas fa-expand" aria-hidden="true"></i>
                                        </span>
                                    </div>
                                    <div class="certificate-info">
                                        <h5 {{ $certificate->translationAttributes('name') }}>{{ $certificate->name }}</h5>
                                    </div>
                                </button>
                            @empty
                                <p>No certificates have been added yet.</p>
                            @endforelse


                        </div>

                    </div>




                    <div class="instructor-profile-footer">

                        <div class="instructor-quote">

                            <i class="fas fa-quote-left"
                               aria-hidden="true"></i>

                            <span data-en="Supporting learners as they build confidence and develop their Arabic communication skills."
                                  data-ar="دعم المتعلمين في بناء ثقتهم وتطوير مهاراتهم في التواصل باللغة العربية."
                                  data-zh="帮助学习者建立信心，提升阿拉伯语沟通能力。">
                                Supporting learners as they build confidence
                                and develop their Arabic communication skills.
                            </span>

                        </div>

                    </div>

                </div>

            </article>



        </div>

    </div>

</section>
<div class="certificate-modal" id="certificateModal">

    <div class="certificate-modal-backdrop"
         id="certificateModalBackdrop"></div>

    <div class="certificate-modal-content">

        <button type="button"
                class="certificate-modal-close"
                id="certificateModalClose"
                aria-label="Close certificate">
            <i class="fas fa-times"></i>
        </button>

        <div class="certificate-modal-header">
            <span data-en="CERTIFICATE PREVIEW"
                  data-ar="معاينة الشهادة"
                  data-zh="证书预览">
                CERTIFICATE PREVIEW
            </span>

            <h3 id="certificateModalTitle">Certificate Title</h3>
        </div>

        <div class="certificate-modal-image">
            <img src=""
                 id="certificateModalImage"
                 alt="Certificate preview">
        </div>

    </div>

</div>


  </main>

 @include('frontend.partials.Footer')



    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  </body>
</html>
