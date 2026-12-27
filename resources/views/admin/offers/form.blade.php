@extends('admin.layouts.app')

@section('title', ($offer->exists ? 'تعديل عرض' : 'إضافة عرض').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.offers.index') }}">العروض</a> <span aria-hidden="true">/</span> {{ $offer->exists ? 'تعديل عرض' : 'إضافة عرض' }}</p>
            <h1>{{ $offer->exists ? 'تعديل بيانات العرض' : 'إضافة عرض جديد' }}</h1>
            <p class="page-description">اربط العرض بكورس واحد أو أكثر بوحدة الساعات، وستُحسب نسبة الخصم وسعر الساعة تلقائيًا.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.offers.index') }}">العودة للعروض</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if ($courses->isEmpty())
        <div class="program-alert program-alert-error" role="alert">
            لا توجد كورسات بوحدة الساعات لربطها بالعروض. أضف كورسًا أو عدّل وحدة مدة كورس موجود.
            <a href="{{ route('admin.courses.index') }}">الانتقال للكورسات</a>
        </div>
    @endif

    @php
        $selectedCourseIds = collect(old('courses', $selectedCourseIds))
            ->map(static fn ($courseId): string => (string) $courseId)
            ->all();
    @endphp

    <form class="panel program-form" method="POST" action="{{ $offer->exists ? route('admin.offers.update', $offer) : route('admin.offers.store') }}">
        @csrf
        @if ($offer->exists)
            @method('PUT')
        @endif

        <div class="program-form-grid">
            <div class="program-field program-field-full">
                <label for="name">اسم العرض <span aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $offer->name) }}" required aria-describedby="name-hint">
                <small id="name-hint">اكتبه بالإنجليزية، وأضف الاسم بالعربية والصينية في آخر النموذج.</small>
                @error('name')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>

            <div class="program-field">
                <label for="count_student">عدد الطلاب <span aria-hidden="true">*</span></label>
                <input id="count_student" name="count_student" type="number" min="1" max="2147483647" step="1" value="{{ old('count_student', $offer->count_student) }}" required>
                @error('count_student')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>

            <div class="program-field">
                <label for="price_type">نوع السعر <span aria-hidden="true">*</span></label>
                <select id="price_type" name="price_type" required aria-describedby="price-type-hint">
                    @foreach ([\App\Models\Offer::PRICE_TYPE_TOTAL => 'إجمالي الكورس', \App\Models\Offer::PRICE_TYPE_HOURLY => 'بالساعة'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('price_type', $offer->price_type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <small id="price-type-hint">عند اختيار «بالساعة» اكتب سعر الساعة الواحدة قبل الخصم وبعده، وسيعرض الموقع سعر الساعة والتوفير وعدد الساعات فقط.</small>
                @error('price_type')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>

            <div class="program-field">
                <label for="price">السعر قبل الخصم <span aria-hidden="true">*</span></label>
                <input id="price" name="price" type="number" min="0.01" max="99999999.99" step="0.01" value="{{ old('price', $offer->price) }}" required>
                @error('price')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>

            <div class="program-field">
                <label for="price_after_discount">السعر بعد الخصم <span aria-hidden="true">*</span></label>
                <input id="price_after_discount" name="price_after_discount" type="number" min="0" max="99999999.99" step="0.01" value="{{ old('price_after_discount', $offer->price_after_discount) }}" required>
                @error('price_after_discount')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>

            <div class="program-field program-field-full">
                <label for="courses">الكورسات المرتبطة بالعرض <span aria-hidden="true">*</span></label>
                <select id="courses" name="courses[]" multiple size="8" required @disabled($courses->isEmpty()) aria-describedby="courses-hint">
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(in_array((string) $course->id, $selectedCourseIds, true))>
                            {{ $course->program?->name ?? 'برنامج غير متاح' }} — {{ number_format((float) $course->programming_duration, 2) }} ساعة — {{ $course->course_instructor }}
                        </option>
                    @endforeach
                </select>
                <small id="courses-hint">يمكن اختيار أكثر من كورس. عدد الساعات وسعر الساعة يُحسبان لكل كورس على حدة، والكورسات بوحدة الأيام أو الشهور غير متاحة هنا.</small>
                @error('courses')<span class="program-field-error">{{ $message }}</span>@enderror
                @foreach ($errors->get('courses.*') as $courseErrors)
                    @foreach ($courseErrors as $error)<span class="program-field-error">{{ $error }}</span>@endforeach
                @endforeach
            </div>

            <div class="program-field program-field-full">
                <small>قيمة الخصم = ((السعر قبل الخصم − السعر بعد الخصم) ÷ السعر قبل الخصم) × 100. في عروض إجمالي الكورس: سعر الساعة = السعر بعد الخصم ÷ عدد ساعات الكورس. في عروض الساعة: إجمالي الكورس = سعر الساعة × عدد ساعات الكورس.</small>
            </div>
        </div>

        @include('admin.partials.translation-fields', ['model' => $offer, 'fields' => [
            ['name' => 'name', 'label' => 'اسم العرض', 'max' => 150],
        ]])

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.offers.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit" @disabled($courses->isEmpty())>{{ $offer->exists ? 'حفظ التعديلات' : 'إضافة العرض' }}</button>
        </div>
    </form>
</div>
@endsection
