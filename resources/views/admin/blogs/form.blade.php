@extends('admin.layouts.app')

@section('title', ($blog->exists ? 'تعديل مدونة' : 'إضافة مدونة').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page blogs-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.blogs.index') }}">المدونات</a> <span aria-hidden="true">/</span> {{ $blog->exists ? 'تعديل المدونة' : 'إضافة مدونة' }}</p>
            <h1>{{ $blog->exists ? 'تعديل المدونة' : 'إضافة مدونة جديدة' }}</h1>
            <p class="page-description">أدخل بيانات المدونة والأسئلة التي تريد عرضها لزوار الموقع.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.blogs.index') }}">العودة للمدونات</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $questions = old('title', $blog->title ?? []);
        $questions = is_array($questions) ? array_values($questions) : [];
        $questions = $questions !== [] ? $questions : [[
            'question_en' => '',
            'question_ar' => '',
            'question_zh' => '',
            'answer_en' => '',
            'answer_ar' => '',
            'answer_zh' => '',
        ]];
    @endphp

    <form class="panel program-form" method="POST" enctype="multipart/form-data" action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}">
        @csrf
        @if ($blog->exists)
            @method('PUT')
        @endif

        <div class="program-form-grid">
            <div class="program-field">
                <label for="name_en">اسم المدونة بالإنجليزية <span aria-hidden="true">*</span></label>
                <input id="name_en" name="name_en" type="text" dir="ltr" value="{{ old('name_en', $blog->name_en ?? $blog->name) }}" maxlength="150" required>
                @error('name_en')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="name_ar">اسم المدونة بالعربية <span aria-hidden="true">*</span></label>
                <input id="name_ar" name="name_ar" type="text" dir="rtl" value="{{ old('name_ar', $blog->name_ar ?? $blog->name) }}" maxlength="150" required>
                @error('name_ar')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="name_zh">اسم المدونة بالصينية <span aria-hidden="true">*</span></label>
                <input id="name_zh" name="name_zh" type="text" dir="ltr" value="{{ old('name_zh', $blog->name_zh ?? $blog->name_ar ?? $blog->name) }}" maxlength="150" required>
                @error('name_zh')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="picture">الصورة <span class="blog-optional">اختياري</span></label>
                <input id="picture" name="picture" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-blog-picture-input>
                <small>JPG أو PNG أو WEBP، وبحجم لا يتجاوز 4 ميجابايت.</small>
                @error('picture')<span class="program-field-error">{{ $message }}</span>@enderror
                <div class="program-picture-preview-wrap">
                    <img
                        class="program-picture-preview"
                        src="{{ $blog->picture ? asset('storage/'.$blog->picture) : '' }}"
                        alt="معاينة صورة المدونة"
                        data-blog-picture-preview
                        @if (! $blog->picture) hidden @endif
                    >
                </div>
            </div>
            <div class="program-field program-field-full">
                <label for="short_description_en">الوصف المختصر بالإنجليزية <span aria-hidden="true">*</span></label>
                <textarea id="short_description_en" name="short_description_en" dir="ltr" rows="3" maxlength="255" required>{{ old('short_description_en', $blog->short_description_en ?? $blog->short_description) }}</textarea>
                @error('short_description_en')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="short_description_ar">الوصف المختصر بالعربية <span aria-hidden="true">*</span></label>
                <textarea id="short_description_ar" name="short_description_ar" dir="rtl" rows="3" maxlength="255" required>{{ old('short_description_ar', $blog->short_description_ar ?? $blog->short_description) }}</textarea>
                @error('short_description_ar')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="short_description_zh">الوصف المختصر بالصينية <span aria-hidden="true">*</span></label>
                <textarea id="short_description_zh" name="short_description_zh" dir="ltr" lang="zh-CN" rows="3" maxlength="255" required>{{ old('short_description_zh', $blog->short_description_zh ?? $blog->short_description_ar ?? $blog->short_description) }}</textarea>
                @error('short_description_zh')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="reading_time">مدة القراءة (بالدقائق) <span aria-hidden="true">*</span></label>
                <input id="reading_time" name="reading_time" type="number" min="1" max="65535" step="1" value="{{ old('reading_time', $blog->reading_time) }}" required>
                @error('reading_time')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            @foreach ([
                'tag_one' => 'التصنيف الأول',
                'tag_two' => 'التصنيف الثاني',
            ] as $tagField => $tagLabel)
                <div class="program-field">
                    <label for="{{ $tagField }}_en">{{ $tagLabel }} بالإنجليزية <span class="blog-optional">اختياري</span></label>
                    <input id="{{ $tagField }}_en" name="{{ $tagField }}_en" type="text" dir="ltr" value="{{ old($tagField.'_en', $blog->{$tagField.'_en'} ?? $blog->{$tagField}) }}" maxlength="80">
                    @error("{$tagField}_en")<span class="program-field-error">{{ $message }}</span>@enderror
                </div>
                <div class="program-field">
                    <label for="{{ $tagField }}_ar">{{ $tagLabel }} بالعربية <span class="blog-optional">اختياري</span></label>
                    <input id="{{ $tagField }}_ar" name="{{ $tagField }}_ar" type="text" dir="rtl" value="{{ old($tagField.'_ar', $blog->{$tagField.'_ar'} ?? $blog->{$tagField}) }}" maxlength="80">
                    @error("{$tagField}_ar")<span class="program-field-error">{{ $message }}</span>@enderror
                </div>
                <div class="program-field">
                    <label for="{{ $tagField }}_zh">{{ $tagLabel }} بالصينية <span class="blog-optional">اختياري</span></label>
                    <input id="{{ $tagField }}_zh" name="{{ $tagField }}_zh" type="text" dir="ltr" lang="zh-CN" value="{{ old($tagField.'_zh', $blog->{$tagField.'_zh'} ?? $blog->{$tagField.'_ar'} ?? $blog->{$tagField}) }}" maxlength="80">
                    @error("{$tagField}_zh")<span class="program-field-error">{{ $message }}</span>@enderror
                </div>
            @endforeach
            <div class="program-field program-field-full">
                <label for="detailed_description_en">الوصف التفصيلي بالإنجليزية <span aria-hidden="true">*</span></label>
                <textarea id="detailed_description_en" name="detailed_description_en" dir="ltr" rows="8" maxlength="50000" required>{{ old('detailed_description_en', $blog->detailed_description_en ?? $blog->detailed_description) }}</textarea>
                @error('detailed_description_en')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="detailed_description_ar">الوصف التفصيلي بالعربية <span aria-hidden="true">*</span></label>
                <textarea id="detailed_description_ar" name="detailed_description_ar" dir="rtl" rows="8" maxlength="50000" required>{{ old('detailed_description_ar', $blog->detailed_description_ar ?? $blog->detailed_description) }}</textarea>
                @error('detailed_description_ar')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="detailed_description_zh">الوصف التفصيلي بالصينية <span aria-hidden="true">*</span></label>
                <textarea id="detailed_description_zh" name="detailed_description_zh" dir="ltr" lang="zh-CN" rows="8" maxlength="50000" required>{{ old('detailed_description_zh', $blog->detailed_description_zh ?? $blog->detailed_description_ar ?? $blog->detailed_description) }}</textarea>
                @error('detailed_description_zh')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <section class="blog-question-section" aria-labelledby="blog-questions-title">
            <div class="blog-question-heading">
                <div>
                    <h2 id="blog-questions-title">الأسئلة والإجابات <span aria-hidden="true">*</span></h2>
                    <p>كل سؤال له شرح، ويمكن عرض الأسئلة وحدها أو مع الشرح حسب مكان العرض.</p>
                </div>
                <button class="program-button program-button-secondary" type="button" data-add-blog-question>إضافة سؤال</button>
            </div>

            <div class="blog-question-list" data-blog-question-list data-next-index="{{ count($questions) }}" data-max-questions="20">
                @foreach ($questions as $index => $question)
                    @php($question = is_array($question) ? $question : [])
                    <fieldset class="blog-question-card" data-blog-question>
                        <legend data-blog-question-title>السؤال {{ $index + 1 }}</legend>
                        <div class="program-form-grid">
                            @foreach ([
                                'en' => 'الإنجليزية',
                                'ar' => 'العربية',
                                'zh' => 'الصينية',
                            ] as $language => $languageLabel)
                                <div class="program-field program-field-full">
                                    <label for="title_{{ $index }}_question_{{ $language }}">نص السؤال {{ $languageLabel }} <span aria-hidden="true">*</span></label>
                                    <textarea id="title_{{ $index }}_question_{{ $language }}" name="title[{{ $index }}][question_{{ $language }}]" dir="{{ $language === 'ar' ? 'rtl' : 'ltr' }}" rows="2" maxlength="255" required>{{ old("title.$index.question_$language", $question["question_$language"] ?? $question['question'] ?? '') }}</textarea>
                                    @error("title.$index.question_$language")<span class="program-field-error">{{ $message }}</span>@enderror
                                </div>
                            @endforeach
                            @foreach ([
                                'en' => 'الإنجليزية',
                                'ar' => 'العربية',
                                'zh' => 'الصينية',
                            ] as $language => $languageLabel)
                                <div class="program-field program-field-full">
                                    <label for="title_{{ $index }}_answer_{{ $language }}">شرح / إجابة السؤال {{ $languageLabel }} <span aria-hidden="true">*</span></label>
                                    <textarea id="title_{{ $index }}_answer_{{ $language }}" name="title[{{ $index }}][answer_{{ $language }}]" dir="{{ $language === 'ar' ? 'rtl' : 'ltr' }}" rows="4" maxlength="10000" required>{{ old("title.$index.answer_$language", $question["answer_$language"] ?? $question['answer'] ?? '') }}</textarea>
                                    @error("title.$index.answer_$language")<span class="program-field-error">{{ $message }}</span>@enderror
                                </div>
                            @endforeach
                        </div>
                        <div class="blog-question-actions">
                            <button class="program-feature-remove" type="button" data-remove-blog-question>حذف السؤال</button>
                        </div>
                    </fieldset>
                @endforeach
            </div>
            @error('title')<span class="program-field-error">{{ $message }}</span>@enderror
        </section>

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.blogs.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit">{{ $blog->exists ? 'حفظ التعديلات' : 'إضافة المدونة' }}</button>
        </div>
    </form>
</div>

<template id="blog-question-template">
    <fieldset class="blog-question-card" data-blog-question>
        <legend data-blog-question-title></legend>
        <div class="program-form-grid">
            @foreach ([
                'en' => 'الإنجليزية',
                'ar' => 'العربية',
                'zh' => 'الصينية',
            ] as $language => $languageLabel)
                <div class="program-field program-field-full">
                    <label for="title___INDEX___question_{{ $language }}">نص السؤال {{ $languageLabel }} <span aria-hidden="true">*</span></label>
                    <textarea id="title___INDEX___question_{{ $language }}" name="title[__INDEX__][question_{{ $language }}]" dir="{{ $language === 'ar' ? 'rtl' : 'ltr' }}" rows="2" maxlength="255" required></textarea>
                </div>
            @endforeach
            @foreach ([
                'en' => 'الإنجليزية',
                'ar' => 'العربية',
                'zh' => 'الصينية',
            ] as $language => $languageLabel)
                <div class="program-field program-field-full">
                    <label for="title___INDEX___answer_{{ $language }}">شرح / إجابة السؤال {{ $languageLabel }} <span aria-hidden="true">*</span></label>
                    <textarea id="title___INDEX___answer_{{ $language }}" name="title[__INDEX__][answer_{{ $language }}]" dir="{{ $language === 'ar' ? 'rtl' : 'ltr' }}" rows="4" maxlength="10000" required></textarea>
                </div>
            @endforeach
        </div>
        <div class="blog-question-actions">
            <button class="program-feature-remove" type="button" data-remove-blog-question>حذف السؤال</button>
        </div>
    </fieldset>
</template>

<script>
    (() => {
        const questionList = document.querySelector('[data-blog-question-list]');
        const questionTemplate = document.querySelector('#blog-question-template');
        const addQuestionButton = document.querySelector('[data-add-blog-question]');

        if (!questionList || !questionTemplate || !addQuestionButton) {
            return;
        }

        const maximumQuestions = Number(questionList.dataset.maxQuestions);
        const updateQuestionCards = () => {
            const cards = [...questionList.querySelectorAll('[data-blog-question]')];

            cards.forEach((card, index) => {
                card.querySelector('[data-blog-question-title]').textContent = `السؤال ${index + 1}`;
            });

            addQuestionButton.disabled = cards.length >= maximumQuestions;
        };

        addQuestionButton.addEventListener('click', () => {
            const questionIndex = Number(questionList.dataset.nextIndex);
            const questionCard = questionTemplate.content.cloneNode(true);

            questionCard.querySelectorAll('[id], [name], [for]').forEach((element) => {
                ['id', 'name', 'for'].forEach((attribute) => {
                    const value = element.getAttribute(attribute);

                    if (value) {
                        element.setAttribute(attribute, value.replaceAll('__INDEX__', String(questionIndex)));
                    }
                });
            });

            questionList.append(questionCard);
            questionList.dataset.nextIndex = String(questionIndex + 1);
            updateQuestionCards();
        });

        questionList.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }

            const removeButton = event.target.closest('[data-remove-blog-question]');

            if (!removeButton) {
                return;
            }

            const cards = questionList.querySelectorAll('[data-blog-question]');

            if (cards.length === 1) {
                cards[0].querySelectorAll('input, textarea').forEach((field) => {
                    field.value = '';
                });
            } else {
                removeButton.closest('[data-blog-question]').remove();
            }

            updateQuestionCards();
        });

        updateQuestionCards();
    })();

    const blogPictureInput = document.querySelector('[data-blog-picture-input]');
    const blogPicturePreview = document.querySelector('[data-blog-picture-preview]');
    let blogPicturePreviewUrl;

    blogPictureInput?.addEventListener('change', () => {
        const picture = blogPictureInput.files?.[0];

        if (!picture || !blogPicturePreview) {
            return;
        }

        if (blogPicturePreviewUrl) {
            URL.revokeObjectURL(blogPicturePreviewUrl);
        }

        blogPicturePreviewUrl = URL.createObjectURL(picture);
        blogPicturePreview.src = blogPicturePreviewUrl;
        blogPicturePreview.hidden = false;
    });
</script>
@endsection
