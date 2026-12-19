<footer class="site-footer">
    <div class="footer-overlay"></div>

    <div class="container">
        <div class="footer-main">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="navbar-brand">
                    <img src="{{ Vite::asset('resources/images/logo-2.png') }}" alt="EduMentra Learning Centre Logo">
                </a>

                <p data-en="Creating meaningful learning experiences that connect people, languages, cultures, and opportunities."
                   data-ar="نصنع تجارب تعليمية هادفة تربط بين الناس واللغات والثقافات والفرص."
                   data-zh="打造有意义的学习体验，连接人与语言、文化及更多机遇。">
                    Creating meaningful learning experiences that connect people, languages, cultures, and opportunities.
                </p>

                <div class="footer-socials">
                    @foreach ($socialMediaLinks as $socialMediaLink)
                        <a href="{{ $socialMediaLink->url }}"
                           aria-label="{{ $socialMediaLink->platform }}"
                           target="_blank"
                           rel="noopener noreferrer">
                            <i class="fas fa-link"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="footer-column">
                <h4 data-en="Quick Links"
                    data-ar="روابط سريعة"
                    data-zh="快速链接">
                    Quick Links
                </h4>

                <ul>
                    <li>
                        <a href="{{ route('home') }}"
                           data-en="Home"
                           data-ar="الرئيسية"
                           data-zh="首页">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.about') }}"
                           data-en="About Us"
                           data-ar="من نحن"
                           data-zh="关于我们">
                            About Us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#programs"
                           data-en="Our Programs"
                           data-ar="برامجنا"
                           data-zh="我们的课程">
                            Our Programs
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#testimonials"
                           data-en="Testimonials"
                           data-ar="آراء المتعلمين"
                           data-zh="学员评价">
                            Testimonials
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#location"
                           data-en="Our Location"
                           data-ar="موقعنا"
                           data-zh="我们的位置">
                            Our Location
                        </a>
                    </li>
                </ul>
            </div>

            <div class="footer-column">
                <h4 data-en="Our Programs"
                    data-ar="برامجنا"
                    data-zh="我们的课程">
                    Our Programs
                </h4>

                <ul>
                    <li>
                        <a href="{{ route('frontend.on-site') }}"
                           data-en="On-site Learning"
                           data-ar="التعلم الحضوري"
                           data-zh="线下学习">
                            On-site Learning
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.online') }}"
                           data-en="Online Learning"
                           data-ar="التعلم عبر الإنترنت"
                           data-zh="在线学习">
                            Online Learning
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.teachers') }}"
                           data-en="Programs for Teachers"
                           data-ar="برامج المعلمين"
                           data-zh="教师培训课程">
                            Programs for Teachers
                        </a>
                    </li>
                </ul>
            </div>

            <div class="footer-column footer-contact">
                <h4 data-en="Get In Touch"
                    data-ar="تواصل معنا"
                    data-zh="联系我们">
                    Get In Touch
                </h4>

                <div class="footer-contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <p @if ($siteSetting) {{ $siteSetting->translationAttributes('address') }} @endif>{{ $siteSetting?->address ?? '16 Obour Buildings, Salah Salem Street, Floor 6, Cairo, Egypt' }}</p>
                </div>

                <div class="footer-contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <a href="tel:{{ $siteSetting?->phone ?? '+201130947464' }}">
                        {{ $siteSetting?->phone ?? '+20 113 094 7464' }}
                    </a>
                </div>

                <div class="footer-contact-item">
                    <i class="fab fa-whatsapp"></i>
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteSetting?->whatsapp_number ?? '201130947464') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Contact EduMentra on WhatsApp">
                        {{ $siteSetting?->whatsapp_number ?? '+20 113 094 7464' }}
                    </a>
                </div>

                <div class="footer-contact-item">
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:{{ $siteSetting?->gmail ?? 'info@edumentra.com' }}">
                        {{ $siteSetting?->gmail ?? 'info@edumentra.com' }}
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p data-en="© 2026 EduMentra. All Rights Reserved."
               data-ar="© 2026 إديو منترا. جميع الحقوق محفوظة."
               data-zh="© 2026 EduMentra。版权所有。">
                © 2026 EduMentra. All Rights Reserved.
            </p>
        </div>
    </div>
</footer>
