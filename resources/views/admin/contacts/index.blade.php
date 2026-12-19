@extends('admin.layouts.app')

@section('title', 'رسائل التواصل | EduMentra')

@section('content')
<div class="dashboard-page programs-page contacts-page">
    <section class="page-heading">
        <div>
            <p class="eyebrow">إدارة الموقع <span aria-hidden="true">/</span> رسائل التواصل</p>
            <h1>رسائل التواصل</h1>
            <p class="page-description">أدر بيانات ورسائل التواصل المسجلة في لوحة التحكم.</p>
        </div>
        <a class="program-button program-button-primary" href="{{ route('admin.contacts.create') }}">
            <span aria-hidden="true">＋</span>
            إضافة رسالة
        </a>
    </section>

    @if (session('status'))
        <div class="program-alert" role="status">{{ session('status') }}</div>
    @endif

    <section class="program-summary" aria-label="ملخص رسائل التواصل">
        <span class="program-summary-icon" aria-hidden="true">✉</span>
        <span><small>إجمالي الرسائل</small><strong>{{ number_format($totalCount) }}</strong></span>
        <span class="program-summary-note">هذه البيانات متاحة لفريق الإدارة المسجل فقط.</span>
    </section>

    <section class="panel program-panel" aria-labelledby="contact-list-title">
        <div class="program-toolbar">
            <div>
                <h2 id="contact-list-title">قائمة الرسائل</h2>
                <p>{{ $search !== '' ? 'نتائج البحث عن: '.$search : 'كل رسائل التواصل المسجلة' }}</p>
            </div>
            <form class="program-search" method="GET" action="{{ route('admin.contacts.index') }}">
                <label class="visually-hidden" for="contact-search">ابحث في رسائل التواصل</label>
                <input id="contact-search" type="search" name="search" value="{{ $search }}" placeholder="ابحث بالاسم أو البريد أو الهاتف">
                <button class="program-button program-button-secondary" type="submit">بحث</button>
                @if ($search !== '')
                    <a class="program-clear" href="{{ route('admin.contacts.index') }}">إلغاء</a>
                @endif
            </form>
        </div>

        @if ($contacts->isEmpty())
            <div class="program-empty">
                <span aria-hidden="true">✉</span>
                <h3>{{ $search !== '' ? 'لا توجد رسائل مطابقة' : 'لا توجد رسائل حتى الآن' }}</h3>
                <p>{{ $search !== '' ? 'جرّب البحث بكلمات أخرى.' : 'ستظهر الرسائل هنا ويمكنك إدارتها من لوحة التحكم.' }}</p>
                @if ($search === '')
                    <a class="program-button program-button-primary" href="{{ route('admin.contacts.create') }}">إضافة أول رسالة</a>
                @endif
            </div>
        @else
            <div class="program-table-scroll">
                <table class="program-table">
                    <thead>
                        <tr>
                            <th scope="col">الاسم</th>
                            <th scope="col">البريد الإلكتروني</th>
                            <th scope="col">الهاتف</th>
                            <th scope="col">الكورس</th>
                            <th scope="col">طريقة التعلم</th>
                            <th scope="col">الجنسية</th>
                            <th scope="col">الرسالة</th>
                            <th scope="col"><span class="visually-hidden">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                            <tr>
                                <td data-label="الاسم"><strong>{{ $contact->name }}</strong></td>
                                <td data-label="البريد الإلكتروني" dir="ltr">{{ $contact->email }}</td>
                                <td data-label="الهاتف" dir="ltr">{{ $contact->phone }}</td>
                                <td data-label="الكورس">{{ $contact->course?->program?->name ?? '—' }}</td>
                                <td data-label="طريقة التعلم">
                                    {{ match ($contact->learning_mode) { 'online' => 'أونلاين', 'offline' => 'أوف لاين', 'hybrid' => 'هجين', default => '—' } }}
                                </td>
                                <td data-label="الجنسية">{{ $contact->nationality ?? '—' }}</td>
                                <td data-label="الرسالة">
                                    <div class="contact-message">{{ \Illuminate\Support\Str::limit($contact->message, 180) }}</div>
                                </td>
                                <td data-label="إجراءات">
                                    <div class="program-row-actions">
                                        <a class="program-action" href="{{ route('admin.contacts.edit', $contact) }}">تعديل</a>
                                        <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" data-admin-confirm-form data-confirm-item="{{ 'رسالة '.$contact->name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="program-action program-action-danger" type="submit">حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="program-pagination">{{ $contacts->links() }}</div>
        @endif
    </section>
</div>
@endsection
