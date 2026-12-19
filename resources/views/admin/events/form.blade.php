@extends('admin.layouts.app')

@section('title', ($event->exists ? 'تعديل فعالية' : 'إضافة فعالية').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page events-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.events.index') }}">الفعاليات</a> <span aria-hidden="true">/</span> {{ $event->exists ? 'تعديل فعالية' : 'إضافة فعالية' }}</p>
            <h1>{{ $event->exists ? 'تعديل بيانات الفعالية' : 'إضافة فعالية جديدة' }}</h1>
            <p class="page-description">أدخل بيانات الفعالية وموعدها ومدتها ومكانها.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.events.index') }}">العودة للفعاليات</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form class="panel program-form" method="POST" enctype="multipart/form-data" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}">
        @csrf
        @if ($event->exists)
            @method('PUT')
        @endif

        <div class="program-form-grid">
            <div class="program-field">
                <label for="name">اسم الفعالية <span aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $event->name) }}" required>
                @error('name')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="title">عنوان الفعالية <span aria-hidden="true">*</span></label>
                <input id="title" name="title" type="text" maxlength="200" value="{{ old('title', $event->title) }}" required>
                @error('title')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="description">الوصف المختصر <span aria-hidden="true">*</span></label>
                <textarea id="description" name="description" rows="3" maxlength="10000" required>{{ old('description', $event->description) }}</textarea>
                @error('description')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="second_description">التفاصيل الكاملة <span aria-hidden="true">*</span></label>
                <textarea id="second_description" name="second_description" rows="7" maxlength="20000" required>{{ old('second_description', $event->second_description) }}</textarea>
                @error('second_description')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="date">تاريخ الفعالية <span aria-hidden="true">*</span></label>
                <input id="date" name="date" type="date" value="{{ old('date', $event->date?->format('Y-m-d')) }}" required>
                @error('date')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="event_time">موعد بدء الفعالية <span aria-hidden="true">*</span></label>
                <input id="event_time" name="event_time" type="time" value="{{ old('event_time', substr((string) $event->event_time, 0, 5)) }}" required>
                @error('event_time')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="time">مدة الفعالية <span aria-hidden="true">*</span></label>
                <input id="time" name="time" type="number" min="0.01" max="999999.99" step="0.01" value="{{ old('time', $event->time) }}" placeholder="مثال: 2 أو 2.5" required>
                <small>أدخل المدة كرقم، ثم اختر وحدتها.</small>
                @error('time')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="duration_unit">وحدة المدة <span aria-hidden="true">*</span></label>
                <select id="duration_unit" name="duration_unit" required>
                    <option value="">اختر الوحدة</option>
                    <option value="hours" @selected(old('duration_unit', $event->duration_unit) === 'hours')>ساعات</option>
                    <option value="days" @selected(old('duration_unit', $event->duration_unit) === 'days')>أيام</option>
                </select>
                @error('duration_unit')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="location">مكان الفعالية <span aria-hidden="true">*</span></label>
                <input id="location" name="location" type="text" maxlength="255" value="{{ old('location', $event->location) }}" required>
                @error('location')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="picture">صورة الفعالية</label>
                @if ($event->picture)
                    <img src="{{ asset('storage/'.$event->picture) }}" alt="{{ $event->title }}" style="width:120px;height:80px;object-fit:cover;border-radius:8px;margin-bottom:8px;">
                @endif
                <input id="picture" name="picture" type="file" accept="image/jpeg,image/png,image/webp">
                @error('picture')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="event_price">سعر الفعالية <span aria-hidden="true">*</span></label>
                <input id="event_price" name="event_price" type="number" min="0" max="99999999.99" step="0.01" value="{{ old('event_price', $event->event_price) }}" required>
                <small>أدخل 0 إذا كانت الفعالية مجانية.</small>
                @error('event_price')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        @include('admin.partials.translation-fields', ['model' => $event, 'fields' => [
            ['name' => 'name', 'label' => 'اسم الفعالية', 'max' => 150],
            ['name' => 'title', 'label' => 'عنوان الفعالية', 'max' => 200],
            ['name' => 'description', 'label' => 'الوصف المختصر', 'type' => 'textarea', 'max' => 10000, 'rows' => 3],
            ['name' => 'second_description', 'label' => 'التفاصيل الكاملة', 'type' => 'textarea', 'max' => 20000, 'rows' => 7],
            ['name' => 'location', 'label' => 'مكان الفعالية', 'max' => 255],
        ]])

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.events.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit">{{ $event->exists ? 'حفظ التعديلات' : 'إضافة الفعالية' }}</button>
        </div>
    </form>
</div>
@endsection
