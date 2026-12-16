@extends('admin.layouts.app')

@section('title', ($eventRegistration->exists ? 'تعديل تسجيل' : 'إضافة تسجيل').' | EduMentra')

@section('content')
<div class="dashboard-page programs-page event-registrations-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow"><a href="{{ route('admin.event-registrations.index') }}">تسجيلات الفعاليات</a> <span aria-hidden="true">/</span> {{ $eventRegistration->exists ? 'تعديل تسجيل' : 'إضافة تسجيل' }}</p>
            <h1>{{ $eventRegistration->exists ? 'تعديل بيانات التسجيل' : 'إضافة تسجيل جديد' }}</h1>
            <p class="page-description">اختر الفعالية وأدخل بيانات المسجل وعدد الحضور.</p>
        </div>
        <a class="program-button program-button-secondary" href="{{ route('admin.event-registrations.index') }}">العودة للتسجيلات</a>
    </section>

    @if ($errors->any())
        <div class="program-alert program-alert-error" role="alert">
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if ($events->isEmpty())
        <div class="program-alert program-alert-error" role="alert">
            لا يمكن إضافة تسجيل قبل إنشاء فعالية.
            <a href="{{ route('admin.events.create') }}">إضافة فعالية جديدة</a>
        </div>
    @endif

    <form class="panel program-form" method="POST" action="{{ $eventRegistration->exists ? route('admin.event-registrations.update', $eventRegistration) : route('admin.event-registrations.store') }}">
        @csrf
        @if ($eventRegistration->exists)
            @method('PUT')
        @endif

        <div class="program-form-grid">
            <div class="program-field program-field-full">
                <label for="event_id">الفعالية <span aria-hidden="true">*</span></label>
                <select id="event_id" name="event_id" required @disabled($events->isEmpty()) aria-describedby="event-id-hint">
                    <option value="">اختر الفعالية</option>
                    @foreach ($events as $availableEvent)
                        <option value="{{ $availableEvent->id }}" @selected((string) old('event_id', $eventRegistration->event_id) === (string) $availableEvent->id)>
                            {{ $availableEvent->name }} — {{ $availableEvent->title }} — {{ $availableEvent->date->format('Y/m/d') }} — {{ number_format((float) $availableEvent->event_price, 2) }}
                        </option>
                    @endforeach
                </select>
                <small id="event-id-hint">يُحفظ سعر الفرد وقت التسجيل حتى لا تتغير تكلفة التسجيلات السابقة عند تعديل سعر الفعالية.</small>
                @error('event_id')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="name">اسم المسجل <span aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $eventRegistration->name) }}" autocomplete="name" required>
                @error('name')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="whatsapp_number">رقم واتساب <span aria-hidden="true">*</span></label>
                <input id="whatsapp_number" name="whatsapp_number" type="tel" inputmode="tel" maxlength="16" value="{{ old('whatsapp_number', $eventRegistration->whatsapp_number) }}" placeholder="+201234567890" dir="ltr" required>
                <small>أدخل الرقم مع مفتاح الدولة، مثل +201234567890.</small>
                @error('whatsapp_number')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="count">عدد الحضور <span aria-hidden="true">*</span></label>
                <input id="count" name="count" type="number" min="1" max="1000000" step="1" value="{{ old('count', $eventRegistration->count) }}" required>
                @error('count')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field">
                <label for="nationality">الجنسية <span aria-hidden="true">*</span></label>
                <input id="nationality" name="nationality" type="text" maxlength="100" value="{{ old('nationality', $eventRegistration->nationality) }}" autocomplete="country-name" required>
                @error('nationality')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
            <div class="program-field program-field-full">
                <label for="notes">ملاحظات</label>
                <textarea id="notes" name="notes" rows="5" maxlength="5000">{{ old('notes', $eventRegistration->notes) }}</textarea>
                <small>اختياري. تُحفظ التكلفة تلقائيًا من سعر الفعالية مضروبًا في عدد الحضور.</small>
                @error('notes')<span class="program-field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="program-form-actions">
            <a class="program-button program-button-secondary" href="{{ route('admin.event-registrations.index') }}">إلغاء</a>
            <button class="program-button program-button-primary" type="submit" @disabled($events->isEmpty())>{{ $eventRegistration->exists ? 'حفظ التعديلات' : 'إضافة التسجيل' }}</button>
        </div>
    </form>
</div>
@endsection
