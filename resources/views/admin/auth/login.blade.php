<!doctype html>
<html lang="{{ config('localization.supported.'.app()->getLocale().'.html_lang') }}" dir="{{ config('localization.supported.'.app()->getLocale().'.direction') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل الدخول | EduMentra</title>

    @fonts
    @vite('resources/css/admin.css')
</head>
<body class="admin-auth-body">
    <main class="auth-layout">
        <section class="auth-intro" aria-label="EduMentra">
            <a class="brand auth-brand" href="{{ route('admin.login') }}" aria-label="EduMentra">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M3 5.5A2.5 2.5 0 0 1 5.5 3H12v17H5.5A2.5 2.5 0 0 0 3 22.5z"></path><path d="M21 5.5A2.5 2.5 0 0 0 18.5 3H12v17h6.5a2.5 2.5 0 0 1 2.5 2.5z"></path><path d="M7 7h2M7 11h2m6-4h2m-2 4h2"></path></svg>
                </span>
                <span class="brand-copy">EduMentra<small>إدارة التعليم</small></span>
            </a>

            <div class="auth-intro-copy">
                <span class="auth-overline"><i></i> مساحة الإدارة</span>
                <h1>كل تفاصيل منصتك التعليمية، <span>في مكان واحد.</span></h1>
                <p>إدارة أوضح للطلاب والدورات، وقرارات مبنية على متابعة يومية.</p>
            </div>

            <div class="auth-intro-footer">
                <span class="auth-mark" aria-hidden="true">E</span>
                <span>منصة تعليمية متصلة وموثوقة</span>
                <span class="auth-intro-version">EDUMENTRA / ADMIN</span>
            </div>
        </section>

        <section class="auth-form-area">
            <div class="auth-form-wrap">
                <span class="auth-kicker">مرحبًا بعودتك</span>
                <h2>تسجيل الدخول</h2>
                <p class="auth-subtitle">أدخل بيانات حساب الإدارة للمتابعة.</p>

                @if ($errors->any())
                    <div class="auth-error" role="alert">{{ $errors->first() }}</div>
                @endif

                <form class="auth-form" method="POST" action="{{ route('admin.login.store') }}">
                    @csrf

                    <label class="auth-label" for="email">البريد الإلكتروني</label>
                    <div class="auth-input-wrap">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path></svg>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" placeholder="admin@example.com" required autofocus>
                    </div>
                    @error('email')<p class="auth-field-error">{{ $message }}</p>@enderror

                    <div class="auth-password-heading">
                        <label class="auth-label" for="password">كلمة المرور</label>
                    </div>
                    <div class="auth-input-wrap">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"></rect><path d="M8 10V7a4 4 0 1 1 8 0v3"></path></svg>
                        <input id="password" name="password" type="password" autocomplete="current-password" placeholder="أدخل كلمة المرور" required>
                    </div>
                    @error('password')<p class="auth-field-error">{{ $message }}</p>@enderror

                    <label class="remember-option" for="remember">
                        <input id="remember" name="remember" type="checkbox" value="1">
                        <span>تذكرني على هذا الجهاز</span>
                    </label>

                    <button class="auth-submit" type="submit">
                        <span>دخول إلى لوحة الإدارة</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
                    </button>
                </form>

                <div class="auth-help">
                    <span class="auth-help-icon" aria-hidden="true">?</span>
                    <span>تحتاج إلى مساعدة؟ <a href="mailto:support@edumentra.org">تواصل مع مسؤول النظام</a></span>
                </div>
            </div>

            <footer class="auth-copyright">
                <span>© {{ now()->year }} EduMentra</span>
                <span>دخول آمن ومشفّر</span>
            </footer>
        </section>
    </main>
</body>
</html>
