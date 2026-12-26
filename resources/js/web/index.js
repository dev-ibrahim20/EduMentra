document.addEventListener("DOMContentLoaded", () => {
    const whatsappNumber = "201130947464";

    /* NAVBAR SCROLL */
    const header = document.getElementById("siteHeader");

    function handleScroll() {
        if (!header) return;
        header.classList.toggle("scrolled", window.scrollY > 35);
    }

    window.addEventListener("scroll", handleScroll);
    handleScroll();

    /* HERO SLIDER */
    const slides = [...document.querySelectorAll(".hero-slide")];
    const dotsContainer = document.querySelector(".slider-dots");
    const currentSlide = document.querySelector(".current-slide");
    const nextBtn = document.querySelector(".next-slide");
    const prevBtn = document.querySelector(".prev-slide");

    let activeIndex = Math.max(
        0,
        slides.findIndex(slide => slide.classList.contains("active"))
    );

    let sliderInterval = null;

    if (slides.length && dotsContainer) {
        dotsContainer.innerHTML = "";

        slides.forEach((slide, index) => {
            const dot = document.createElement("button");

            dot.type = "button";
            dot.className = `slider-dot ${index === activeIndex ? "active" : ""}`;
            dot.setAttribute("aria-label", `Go to slide ${index + 1}`);

            dot.addEventListener("click", () => {
                goToSlide(index);
                restartSlider();
            });

            dotsContainer.appendChild(dot);
        });

        const dots = [...dotsContainer.querySelectorAll(".slider-dot")];

        function goToSlide(index) {
            slides[activeIndex]?.classList.remove("active");
            dots[activeIndex]?.classList.remove("active");

            activeIndex = (index + slides.length) % slides.length;

            slides[activeIndex].classList.add("active");
            dots[activeIndex]?.classList.add("active");

            if (currentSlide) {
                currentSlide.textContent = String(activeIndex + 1).padStart(2, "0");
            }
        }

        function startSlider() {
            if (slides.length <= 1) return;

            sliderInterval = window.setInterval(() => {
                goToSlide(activeIndex + 1);
            }, 8000);
        }

        function restartSlider() {
            window.clearInterval(sliderInterval);
            startSlider();
        }

        nextBtn?.addEventListener("click", () => {
            goToSlide(activeIndex + 1);
            restartSlider();
        });

        prevBtn?.addEventListener("click", () => {
            goToSlide(activeIndex - 1);
            restartSlider();
        });

        startSlider();
    }

    /* DESKTOP HOVER DROPDOWNS */
    const dropdowns = document.querySelectorAll(".navbar .dropdown");

    dropdowns.forEach(dropdown => {
        const menu = dropdown.querySelector(".dropdown-menu");

        dropdown.addEventListener("mouseenter", () => {
            if (window.innerWidth >= 1200) {
                dropdown.classList.add("show");
                menu?.classList.add("show");
            }
        });

        dropdown.addEventListener("mouseleave", () => {
            if (window.innerWidth >= 1200) {
                dropdown.classList.remove("show");
                menu?.classList.remove("show");
            }
        });
    });

    window.addEventListener("resize", () => {
        if (window.innerWidth < 1200) {
            dropdowns.forEach(dropdown => {
                dropdown.classList.remove("show");
                dropdown.querySelector(".dropdown-menu")?.classList.remove("show");
            });
        }
    });

    /* TESTIMONIALS SWIPER */
    let testimonialsSwiper = null;

    const testimonialsElement = document.querySelector(".testimonialsSwiper");

    if (testimonialsElement && typeof Swiper !== "undefined") {
        testimonialsSwiper = new Swiper(".testimonialsSwiper", {
            slidesPerView: 1,
            spaceBetween: 25,
            loop: true,
            speed: 800,

            autoplay: {
                delay: 4500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },

            breakpoints: {
                576: {
                    slidesPerView: 2,
                    spaceBetween: 20
                },

                992: {
                    slidesPerView: 3,
                    spaceBetween: 20
                }
            },

            observer: true,
            observeParents: true
        });
    }

    /* LANGUAGE SWITCHER */
    const languageOptions = document.querySelectorAll(".language-option");
    const selectedLanguage = document.querySelector(".selected-language");

    const languageTitles = {
        en: [
            'Discover Arabic. <span>Connect</span> with the World.',
            'More Than Language. <span>A Cultural</span> Journey.',
            'Learn Arabic. <span>Open New</span> Opportunities.'
        ],

        ar: [
            'اكتشف العربية. <span>تواصل</span> مع العالم.',
            'أكثر من لغة. <span>إنها رحلة</span> ثقافية.',
            'تعلم العربية. <span>وافتح آفاقاً</span> جديدة.'
        ],

        zh: [
            '探索阿拉伯语，<span>与世界</span>建立联系。',
            '不止是一门语言，<span>更是一场文化</span>之旅。',
            '学习阿拉伯语，<span>开启全新</span>机遇。'
        ]
    };

    function changeLanguage(language) {
        const contentLanguage = ["en", "ar", "zh"].includes(language)
            ? language
            : "en";

        const direction = contentLanguage === "ar" ? "rtl" : "ltr";

        const htmlLanguage = {
            en: "en",
            ar: "ar",
            zh: "zh-CN"
        };

        document.documentElement.lang = htmlLanguage[contentLanguage];
        document.documentElement.dir = direction;

        if (selectedLanguage) {
            selectedLanguage.textContent = contentLanguage.toUpperCase();
        }

        document.querySelectorAll("[data-en]").forEach(element => {
            const slide = element.closest(".hero-slide");
            const slideIndex = slide ? slides.indexOf(slide) : -1;

            if (
                element.tagName === "H1" &&
                slideIndex >= 0 &&
                languageTitles[contentLanguage]?.[slideIndex]
            ) {
                element.innerHTML = languageTitles[contentLanguage][slideIndex];
                return;
            }

            const translation = contentLanguage === "ar"
                ? element.dataset.ar
                : contentLanguage === "zh"
                    ? element.dataset.zh
                    : element.dataset.en;

            if (element.hasAttribute("data-text-only")) {
                element.textContent =
                    translation || element.dataset.en || element.textContent;
            } else {
                element.innerHTML =
                    translation || element.dataset.en || element.innerHTML;
            }
        });

        document.querySelectorAll("[data-localized-group]").forEach(group => {
            const copies = [...group.querySelectorAll("[data-localized-copy]")];
            const visibleCopy =
                group.querySelector(`[data-localized-copy="${contentLanguage}"]`) ||
                group.querySelector('[data-localized-copy="en"]');

            copies.forEach(copy => {
                copy.hidden = copy !== visibleCopy;
            });
        });

        document.querySelectorAll("[data-localized-alt]").forEach(image => {
            image.alt =
                image.getAttribute(`data-alt-${contentLanguage}`) ||
                image.getAttribute("data-alt-en") ||
                image.alt;
        });

        document.querySelectorAll("[data-placeholder-en]").forEach(input => {
            input.placeholder =
                input.getAttribute(`data-${contentLanguage}-placeholder`) ||
                input.getAttribute("data-placeholder-en") ||
                input.placeholder;
        });

        languageOptions.forEach(option => {
            option.classList.toggle(
                "active",
                option.dataset.lang === contentLanguage
            );
        });

        if (testimonialsSwiper) {
            requestAnimationFrame(() => {
                testimonialsSwiper.changeLanguageDirection(direction);
                testimonialsSwiper.update();
            });
        }

        localStorage.setItem("edumentra-language", contentLanguage);
    }

    languageOptions.forEach(option => {
        option.addEventListener("click", () => {
            changeLanguage(option.dataset.lang);
        });
    });

    const savedLanguage = localStorage.getItem("edumentra-language");

    const initialLanguage = ["en", "ar", "zh"].includes(savedLanguage)
        ? savedLanguage
        : "en";

    changeLanguage(initialLanguage);

    /* VIDEO MODAL */
    const videoModal = document.getElementById("videoModal");

    const openVideoBtns = document.querySelectorAll(
        "#openVideo, .open-video-modal, .video-btn"
    );

    const closeVideoBtn = document.getElementById("closeVideo");
    const popupVideo = document.getElementById("popupVideo");

    function openVideoModal() {
        if (!videoModal || !popupVideo) return;

        videoModal.classList.add("active");
        videoModal.setAttribute("aria-hidden", "false");

        document.body.style.overflow = "hidden";

        popupVideo.currentTime = 0;

        popupVideo.play().catch(error => {
            console.log("Video playback requires user interaction.", error);
        });
    }

    function closeVideoModal() {
        if (!videoModal || !popupVideo) return;

        videoModal.classList.remove("active");
        videoModal.setAttribute("aria-hidden", "true");

        document.body.style.overflow = "";

        popupVideo.pause();
        popupVideo.currentTime = 0;
    }

    openVideoBtns.forEach(button => {
        button.addEventListener("click", openVideoModal);
    });

    closeVideoBtn?.addEventListener("click", closeVideoModal);

    videoModal?.addEventListener("click", event => {
        if (event.target === videoModal) {
            closeVideoModal();
        }
    });

    /* FAQ ACCORDION */
    document.querySelectorAll(".faq-question").forEach(button => {
        button.addEventListener("click", () => {
            const currentItem = button.closest(".faq-item");

            if (!currentItem) return;

            const isActive = currentItem.classList.contains("active");

            document.querySelectorAll(".faq-item").forEach(item => {
                item.classList.remove("active");

                item.querySelector(".faq-question")?.setAttribute(
                    "aria-expanded",
                    "false"
                );

                const icon = item.querySelector(".faq-toggle i");

                if (icon) {
                    icon.className = "fas fa-plus";
                }
            });

            if (!isActive) {
                currentItem.classList.add("active");

                button.setAttribute("aria-expanded", "true");

                const icon = currentItem.querySelector(".faq-toggle i");

                if (icon) {
                    icon.className = "fas fa-minus";
                }
            }
        });
    });

    /* MOBILE NAVIGATION */
    const navLinks = document.querySelectorAll(
        ".navbar-nav .nav-link:not(.dropdown-toggle)"
    );

    const navbarCollapse = document.getElementById("mainNavigation");

    navLinks.forEach(link => {
        link.addEventListener("click", () => {
            if (
                window.innerWidth < 1200 &&
                navbarCollapse &&
                typeof bootstrap !== "undefined"
            ) {
                bootstrap.Collapse
                    .getOrCreateInstance(navbarCollapse, { toggle: false })
                    .hide();
            }
        });
    });

    /* BLOG PAGINATION */
    const blogGrid = document.getElementById("blogGrid");

    if (blogGrid) {
        const blogCards = [...blogGrid.querySelectorAll(".blog-card")];

        const paginationNumbers = document.getElementById("blogPaginationNumbers");
        const prevButton = document.getElementById("blogPrev");
        const nextButton = document.getElementById("blogNext");
        const resultsInfo = document.getElementById("blogResultsInfo");

        if (paginationNumbers && prevButton && nextButton) {
            let currentBlogPage = 1;
            let blogPerPage = window.innerWidth <= 575 ? 3 : 6;

            function renderBlogPagination() {
                const totalPages = Math.ceil(blogCards.length / blogPerPage);

                const startIndex = (currentBlogPage - 1) * blogPerPage;

                const endIndex = Math.min(
                    startIndex + blogPerPage,
                    blogCards.length
                );

                blogCards.forEach((card, index) => {
                    card.style.display =
                        index >= startIndex && index < endIndex ? "" : "none";
                });

                paginationNumbers.innerHTML = "";

                for (let page = 1; page <= totalPages; page++) {
                    const button = document.createElement("button");

                    button.type = "button";
                    button.className =
                        `pagination-number ${page === currentBlogPage ? "active" : ""}`;

                    button.textContent = page;

                    button.setAttribute("aria-label", `Page ${page}`);

                    button.setAttribute(
                        "aria-current",
                        page === currentBlogPage ? "page" : "false"
                    );

                    button.addEventListener("click", () => {
                        currentBlogPage = page;

                        renderBlogPagination();
                        scrollToBlog();
                    });

                    paginationNumbers.appendChild(button);
                }

                prevButton.disabled = currentBlogPage === 1;

                nextButton.disabled =
                    currentBlogPage === totalPages || totalPages === 0;

                if (resultsInfo) {
                    const currentLanguage =
                        localStorage.getItem("edumentra-language") || "en";

                    const messages = {
                        en: `Showing ${blogCards.length ? startIndex + 1 : 0}–${endIndex} of ${blogCards.length} articles`,
                        ar: `عرض ${blogCards.length ? startIndex + 1 : 0}–${endIndex} من أصل ${blogCards.length} مقال`,
                        zh: `显示第 ${blogCards.length ? startIndex + 1 : 0}–${endIndex} 篇，共 ${blogCards.length} 篇文章`
                    };

                    resultsInfo.textContent =
                        messages[currentLanguage] || messages.en;
                }
            }

            function scrollToBlog() {
                blogGrid.scrollIntoView({
                    behavior: "smooth",
                    block: "start"
                });
            }

            prevButton.addEventListener("click", () => {
                if (currentBlogPage > 1) {
                    currentBlogPage--;

                    renderBlogPagination();
                    scrollToBlog();
                }
            });

            nextButton.addEventListener("click", () => {
                const totalPages = Math.ceil(blogCards.length / blogPerPage);

                if (currentBlogPage < totalPages) {
                    currentBlogPage++;

                    renderBlogPagination();
                    scrollToBlog();
                }
            });

            let blogResizeTimer;

            window.addEventListener("resize", () => {
                window.clearTimeout(blogResizeTimer);

                blogResizeTimer = window.setTimeout(() => {
                    const newPerPage = window.innerWidth <= 575 ? 3 : 6;

                    if (newPerPage !== blogPerPage) {
                        blogPerPage = newPerPage;
                        currentBlogPage = 1;

                        renderBlogPagination();
                    }
                }, 150);
            });

            renderBlogPagination();
        }
    }

    /* CONTACT FORM */
const contactForm = document.getElementById("eduContactForm");

if (contactForm) {
    const contactName = document.getElementById("contactName");
    const contactEmail = document.getElementById("contactEmail");
    const contactPhone = document.getElementById("contactPhone");
    const contactNationality = document.getElementById("contactNationality");
    const contactInterest = document.getElementById("contactInterest");
    const contactMode = document.getElementById("contactMode");
    const contactMessage = document.getElementById("contactMessage");

    function showError(input, message) {
        if (!input) return;

        clearError(input);

        input.classList.add("input-error");

        const error = document.createElement("small");
        error.className = "form-error-message";
        error.textContent = message;

        const wrapper = input.closest(".form-input-wrap") || input;

        wrapper.insertAdjacentElement("afterend", error);
    }

    function clearError(input) {
        if (!input) return;

        input.classList.remove("input-error");

        const group = input.closest(".form-group") || input.parentElement;

        group?.querySelector(".form-error-message")?.remove();
    }

    function validateName() {
        if (!contactName) return false;

        if (contactName.value.trim().length < 3) {
            showError(contactName, "Please enter your full name.");
            return false;
        }

        clearError(contactName);
        return true;
    }

    function validateEmail() {
        if (!contactEmail) return false;

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

        if (!emailRegex.test(contactEmail.value.trim())) {
            showError(contactEmail, "Please enter a valid email address.");
            return false;
        }

        clearError(contactEmail);
        return true;
    }

    function validatePhone() {
        if (!contactPhone) return false;

        const phone = contactPhone.value.trim().replace(/[\s\-().+]/g, "");

        if (!/^\d{7,15}$/.test(phone)) {
            showError(contactPhone, "Please enter a valid phone number.");
            return false;
        }

        clearError(contactPhone);
        return true;
    }

    function validateNationality() {
        if (!contactNationality) return false;

        if (contactNationality.value.trim().length < 2) {
            showError(contactNationality, "Please enter your nationality.");
            return false;
        }

        clearError(contactNationality);
        return true;
    }

    function validateMessage() {
        if (!contactMessage) return false;

        if (contactMessage.value.trim().length < 10) {
            showError(
                contactMessage,
                "Message must be at least 10 characters."
            );
            return false;
        }

        clearError(contactMessage);
        return true;
    }

    contactName?.addEventListener("input", validateName);
    contactEmail?.addEventListener("input", validateEmail);
    contactPhone?.addEventListener("input", validatePhone);
    contactNationality?.addEventListener("input", validateNationality);
    contactMessage?.addEventListener("input", validateMessage);

    contactInterest?.addEventListener("change", () => clearError(contactInterest));
    contactMode?.addEventListener("change", () => clearError(contactMode));

    contactForm.addEventListener("submit", event => {
        event.preventDefault();

        const isNameValid = validateName();
        const isEmailValid = validateEmail();
        const isPhoneValid = validatePhone();
        const isNationalityValid = validateNationality();
        const isMessageValid = validateMessage();

        const isInterestValid = contactInterest?.value.trim() !== "";
        const isModeValid = contactMode?.value.trim() !== "";

        if (!isInterestValid && contactInterest) {
            showError(contactInterest, "Please select a learning path.");
        }

        if (!isModeValid && contactMode) {
            showError(contactMode, "Please select your preferred learning mode.");
        }

        if (
            !isNameValid ||
            !isEmailValid ||
            !isPhoneValid ||
            !isNationalityValid ||
            !isMessageValid ||
            !isInterestValid ||
            !isModeValid
        ) {
            contactForm.querySelector(".input-error")?.focus();
            return;
        }

        const name = contactName.value.trim();
        const email = contactEmail.value.trim();
        const phone = contactPhone.value.trim();
        const nationality = contactNationality.value.trim();
        const interest = contactInterest.value;
        const mode = contactMode.value;
        const message = contactMessage.value.trim();

        const whatsappMessage = `
*New Contact Enquiry - EduMentra*

*Full Name:* ${name}

*Email Address:* ${email}

*Phone Number:* ${phone}

*Nationality:* ${nationality}

*Learning Interest:* ${interest}

*Preferred Learning Mode:* ${mode}

*Message:*
${message}
        `.trim();

        const whatsappURL =
            `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(whatsappMessage)}`;

        const whatsappWindow = window.open(whatsappURL, "_blank");

        if (whatsappWindow) {
            contactForm.reset();

            contactForm.querySelectorAll(".form-error-message").forEach(error => {
                error.remove();
            });

            contactForm.querySelectorAll(".input-error").forEach(input => {
                input.classList.remove("input-error");
            });
        } else {
            alert("Please allow pop-ups to continue to WhatsApp.");
        }
    });
}

     const courseModal = document.getElementById("courseBookingModal");

    const openCourseButton = document.getElementById("openCourseBooking");
    const closeCourseButton = document.getElementById("closeCourseBooking");
    const courseBackdrop = document.getElementById("courseBookingBackdrop");
    const courseForm = document.getElementById("courseBookingForm");

    if (courseModal && courseForm) {
        const courseSelect = document.getElementById("bookingCourse");

 
const pricingPlans = {
    group: {
        name: "Group Class (6 students)",
        price: 162,
        originalPrice: 180,
        hours: 25,
        rate: 6.48,
        saving: 18
    },

    semi: {
        name: "Semi-Private (2 students)",
        price: 216,
        originalPrice: 240,
        hours: 25,
        rate: 8.64,
        saving: 24
    },

    private: {
        name: "Private Class (1 student)",
        price: 270,
        originalPrice: 300,
        hours: 25,
        rate: 10.80,
        saving: 30
    },

    perHour: {
        name: "Pay-Per-Hour Flexible Study",
        price: 11.70,
        originalPrice: 13,
        hours: 1,
        rate: 11.70,
        saving: 1.30
    }
};

const pricingCards = document.querySelectorAll(
    ".course-pricing-card"
);

const pricingRadios = document.querySelectorAll(
    'input[name="coursePricing"]'
);

const selectedPlanName = document.getElementById(
    "selectedPlanName"
);

const selectedPlanHours = document.getElementById(
    "selectedPlanHours"
);

const selectedPlanPrice = document.getElementById(
    "selectedPlanPrice"
);

const bookingStudyFormat = document.getElementById(
    "bookingStudyFormat"
);

const bookingSelectedPrice = document.getElementById(
    "bookingSelectedPrice"
);

const bookSelectedPlan = document.getElementById(
    "bookSelectedPlan"
);

const hourlySelectButton = document.querySelector(
    ".hourly-select-btn"
);

let selectedPricingPlan = "group";


function updatePricingSelection(planId) {

    const plan = pricingPlans[planId];

    if (!plan) return;

    selectedPricingPlan = planId;

 
    pricingCards.forEach(card => {

        const isSelected = card.dataset.plan === planId;

        card.classList.toggle("selected", isSelected);

        const radio = card.querySelector(
            'input[name="coursePricing"]'
        );

        if (radio) {
            radio.checked = isSelected;
        }

        const label = card.querySelector(
            ".pricing-select-label span"
        );

        if (label) {

            const lang = getLanguage();

            const translations = {
                en: isSelected ? "Selected" : "Select Plan",
                ar: isSelected ? "تم الاختيار" : "اختر هذا النظام",
                zh: isSelected ? "已选择" : "选择此方案"
            };

            label.textContent = translations[lang];
        }

    });


 
    const lang = getLanguage();

    const translatedNames = {
        group: {
            en: "Group Class",
            ar: "مجموعة دراسية",
            zh: "小组课程"
        },

        semi: {
            en: "Semi-Private",
            ar: "مجموعة صغيرة",
            zh: "双人课程"
        },

        private: {
            en: "Private Class",
            ar: "دراسة فردية",
            zh: "一对一课程"
        },

        perHour: {
            en: "Pay-Per-Hour",
            ar: "الدراسة بالساعة",
            zh: "按小时学习"
        }
    };

    if (selectedPlanName) {
        selectedPlanName.textContent =
            translatedNames[planId][lang];
    }

    if (selectedPlanHours) {

        selectedPlanHours.textContent =
            plan.hours === 1
                ? "1 Hour"
                : `${plan.hours} Hours per Level`;

    }

    if (selectedPlanPrice) {
        selectedPlanPrice.textContent =
            `$${plan.price.toFixed(2)}`;
    }


    // Synchronize with booking form

    if (bookingStudyFormat) {
        bookingStudyFormat.value = planId;
    }

    if (bookingSelectedPrice) {
        bookingSelectedPrice.textContent =
            `$${plan.price.toFixed(2)}`;
    }

}


 
pricingRadios.forEach(radio => {

    radio.addEventListener("change", function () {

        if (this.checked) {
            updatePricingSelection(this.value);
        }

    });

});


 
hourlySelectButton?.addEventListener("click", function () {

    updatePricingSelection("hour");

    document.getElementById("coursePricing")?.scrollIntoView({
        behavior: "smooth",
        block: "center"
    });

});


 
bookingStudyFormat?.addEventListener("change", function () {

    updatePricingSelection(this.value);

});


 
bookSelectedPlan?.addEventListener("click", function () {

    updatePricingSelection(selectedPricingPlan);

    openCourseModal();

});


 
updatePricingSelection("group");

        const otherCourseField = document.getElementById("otherCourseField");
        const otherCourseInput = document.getElementById("bookingOtherCourse");

        const phoneInput = document.getElementById("bookingPhone");
        const fullNameInput = document.getElementById("bookingFullName");

        function openCourseModal() {
            courseModal.classList.add("active");

            courseModal.setAttribute("aria-hidden", "false");

            document.body.classList.add("booking-modal-open");

            window.setTimeout(() => {
                fullNameInput?.focus();
            }, 150);
        }

        function closeCourseModal() {
            courseModal.classList.remove("active");

            courseModal.setAttribute("aria-hidden", "true");

            document.body.classList.remove("booking-modal-open");
        }

        openCourseButton?.addEventListener("click", event => {
            event.preventDefault();
            openCourseModal();
        });

        closeCourseButton?.addEventListener("click", closeCourseModal);

        courseBackdrop?.addEventListener("click", closeCourseModal);

        document.addEventListener("keydown", event => {
            if (
                event.key === "Escape" &&
                courseModal.classList.contains("active")
            ) {
                closeCourseModal();
            }

            if (
                event.key === "Escape" &&
                videoModal?.classList.contains("active")
            ) {
                closeVideoModal();
            }
        });

        function updateOtherCourseField() {
            if (
                !courseSelect ||
                !otherCourseField ||
                !otherCourseInput
            ) {
                return;
            }

            const isOther = courseSelect.value === "Other";

            otherCourseField.hidden = !isOther;

            otherCourseInput.required = isOther;

            if (!isOther) {
                otherCourseInput.value = "";
            }
        }

        courseSelect?.addEventListener(
            "change",
            updateOtherCourseField
        );

        function getSelectedValue(name) {
            const selected = courseForm.querySelector(
                `input[name="${name}"]:checked`
            );

            return selected ? selected.value : "";
        }

        function getLanguage() {
            const lang = document.documentElement.lang.toLowerCase();

            if (lang.startsWith("ar")) return "ar";
            if (lang.startsWith("zh")) return "zh";

            return "en";
        }

        function updateCoursePlaceholders() {
            const lang = getLanguage();

            courseForm.querySelectorAll("[data-en-placeholder]").forEach(input => {
                const placeholder = input.getAttribute(
                    `data-${lang}-placeholder`
                );

                if (placeholder) {
                    input.placeholder = placeholder;
                }
            });
        }

        updateCoursePlaceholders();

        const languageObserver = new MutationObserver(
            updateCoursePlaceholders
        );

        languageObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ["lang"]
        });

        phoneInput?.addEventListener("input", function () {
            this.setCustomValidity("");
        });

        courseForm.addEventListener("submit", event => {
            event.preventDefault();

            if (!courseForm.reportValidity()) {
                return;
            }

            const phone = phoneInput?.value.trim() || "";

            const phoneRegex = /^\+[1-9]\d{7,14}$/;

            if (!phoneRegex.test(phone)) {
                phoneInput?.setCustomValidity(
                    "Please enter a valid international WhatsApp number starting with + and including the country code."
                );

                phoneInput?.reportValidity();

                return;
            }

            phoneInput?.setCustomValidity("");

            const selectedCourse = courseSelect?.value || "";

            const course = selectedCourse === "Other"
                ? otherCourseInput?.value.trim() || ""
                : selectedCourse;

            const formData = {
                fullName: fullNameInput?.value.trim() || "",

                gender: getSelectedValue("gender"),

                phone,

                course,

                level: document.getElementById("bookingLevel")?.value || "",

                nationality:
                    document.getElementById("bookingNationality")?.value.trim() || "",

                city:
                    document.getElementById("bookingCity")?.value.trim() || "",

                age:
                    document.getElementById("bookingAge")?.value || "",

                communication: getSelectedValue("communication"),

                learningMode: getSelectedValue("learningMode"),

                objectives:
                    document.getElementById("bookingObjectives")?.value.trim() || ""
            };

            const message = `
*New Course Registration - EduMentra*

*Full Name:* ${formData.fullName}
*Gender:* ${formData.gender}
*WhatsApp Number:* ${formData.phone}
*Required Course:* ${formData.course}
*Current Level:* ${formData.level}
*Nationality:* ${formData.nationality}
*City of Residence:* ${formData.city}
*Age:* ${formData.age}
*Preferred Communication Language:* ${formData.communication}
*Preferred Learning Mode:* ${formData.learningMode}

*Main Learning Objectives:*
${formData.objectives}
            `.trim();

            const whatsappURL =
                `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;

            const whatsappWindow = window.open(
                whatsappURL,
                "_blank"
            );

            if (!whatsappWindow) {
                alert("Please allow pop-ups to continue to WhatsApp.");
                return;
            }

            courseForm.reset();

            updateOtherCourseField();

            closeCourseModal();
        });
    }

    /* EVENT REGISTRATION MODAL */
    const eventModal = document.getElementById("eventRegistrationModal");
    const openEventButton = document.getElementById("openEventRegistration");
    const closeEventButton = document.getElementById("closeEventRegistration");
    const eventBackdrop = document.getElementById("eventRegistrationBackdrop");
    const eventForm = document.getElementById("eventRegistrationForm");

    if (eventModal && openEventButton && eventForm) {
        const eventNameElement = document.querySelector(".event-details-header h1");
        const eventPriceElement = document.querySelector(".event-price");
        const eventPhoneInput = document.getElementById("eventPhone");
        const eventFullNameInput = document.getElementById("eventFullName");

        function openEventModal() {
            eventModal.classList.add("active");
            eventModal.setAttribute("aria-hidden", "false");
            document.body.style.overflow = "hidden";

            window.setTimeout(() => {
                eventFullNameInput?.focus();
            }, 150);
        }

        function closeEventModal() {
            eventModal.classList.remove("active");
            eventModal.setAttribute("aria-hidden", "true");
            document.body.style.overflow = "";
        }

        openEventButton.addEventListener("click", event => {
            event.preventDefault();
            openEventModal();
        });

        closeEventButton?.addEventListener("click", closeEventModal);
        eventBackdrop?.addEventListener("click", closeEventModal);

        document.addEventListener("keydown", event => {
            if (
                event.key === "Escape" &&
                eventModal.classList.contains("active")
            ) {
                closeEventModal();
            }
        });

        function updateEventPlaceholders() {
            const lang = document.documentElement.lang.toLowerCase().startsWith("ar")
                ? "ar"
                : document.documentElement.lang.toLowerCase().startsWith("zh")
                    ? "zh"
                    : "en";

            eventForm.querySelectorAll("[data-en-placeholder]").forEach(input => {
                const placeholder = input.getAttribute(`data-${lang}-placeholder`);

                if (placeholder) {
                    input.placeholder = placeholder;
                }
            });
        }

        updateEventPlaceholders();

        const eventLanguageObserver = new MutationObserver(updateEventPlaceholders);

        eventLanguageObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ["lang"]
        });

        eventPhoneInput?.addEventListener("input", function () {
            this.setCustomValidity("");
        });

        eventForm.addEventListener("submit", event => {
            event.preventDefault();

            if (!eventForm.reportValidity()) {
                return;
            }

            const phone = eventPhoneInput?.value.trim() || "";
            const phoneRegex = /^\+[1-9]\d{7,14}$/;

            if (!phoneRegex.test(phone)) {
                eventPhoneInput?.setCustomValidity(
                    "Please enter a valid international WhatsApp number starting with + and including the country code."
                );

                eventPhoneInput?.reportValidity();
                return;
            }

            eventPhoneInput?.setCustomValidity("");

            const formData = new FormData(eventForm);

            const registrationData = {
                event: eventNameElement?.innerText.trim() || "EduMentra Event",
                price: eventPriceElement?.innerText.trim() || "To be announced",
                fullName: formData.get("fullName")?.toString().trim() || "",
                phone,
                participants: formData.get("participants") || "1",
                nationality: formData.get("nationality")?.toString().trim() || "Not provided",
                notes: formData.get("notes")?.toString().trim() || "None"
            };

            const message = `
*New Event Registration - EduMentra*

*Event:* ${registrationData.event}
*Event Price:* ${registrationData.price}

*Full Name:* ${registrationData.fullName}
*WhatsApp Number:* ${registrationData.phone}
*Number of Participants:* ${registrationData.participants}
*Nationality:* ${registrationData.nationality}

*Additional Notes:*
${registrationData.notes}
            `.trim();

            const whatsappURL =
                `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;

            const whatsappWindow = window.open(whatsappURL, "_blank");

            if (!whatsappWindow) {
                alert("Please allow pop-ups to continue to WhatsApp.");
                return;
            }

            eventForm.reset();
            closeEventModal();
            updateEventPlaceholders();
        });
    }

    /* CERTIFICATE MODAL */
    const certificateCards = document.querySelectorAll(".certificate-card");
    const certificateModal = document.getElementById("certificateModal");
    const certificateModalImage = document.getElementById("certificateModalImage");
    const certificateModalTitle = document.getElementById("certificateModalTitle");
    const certificateModalClose = document.getElementById("certificateModalClose");
    const certificateModalBackdrop = document.getElementById("certificateModalBackdrop");

    if (
        certificateModal &&
        certificateModalImage &&
        certificateModalTitle
    ) {
        const closeCertificateModal = () => {
            certificateModal.classList.remove("active");
            document.body.classList.remove("certificate-modal-open");

            setTimeout(() => {
                if (!certificateModal.classList.contains("active")) {
                    certificateModalImage.src = "";
                }
            }, 300);
        };

        certificateCards.forEach(card => {
            card.addEventListener("click", () => {
                const image = card.dataset.certificate;
                const title =
                    card.querySelector(".certificate-info h5")?.textContent.trim() ||
                    card.dataset.title;

                if (!image) return;

                certificateModalImage.src = image;
                certificateModalTitle.textContent = title || "Certificate";

                certificateModal.classList.add("active");
                document.body.classList.add("certificate-modal-open");
            });
        });

        certificateModalClose?.addEventListener("click", closeCertificateModal);

        certificateModalBackdrop?.addEventListener("click", closeCertificateModal);

        document.addEventListener("keydown", event => {
            if (
                event.key === "Escape" &&
                certificateModal.classList.contains("active")
            ) {
                closeCertificateModal();
            }
        });
    }
});