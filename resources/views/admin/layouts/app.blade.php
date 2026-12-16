<!doctype html>
<html lang="{{ config('localization.supported.'.app()->getLocale().'.html_lang') }}" dir="{{ config('localization.supported.'.app()->getLocale().'.direction') }}">
    @include('admin.partials.head')
    <body>
        <div class="app-shell">
            @include('admin.partials.sidebar')

            <div class="workspace">
                @include('admin.partials.topbar')

                <main class="workspace-main" id="main-content">
                    @yield('content')
                </main>

                @include('admin.partials.footer')
            </div>
        </div>
        <dialog class="admin-confirm-dialog" data-admin-confirm-dialog aria-labelledby="admin-confirm-title" aria-describedby="admin-confirm-description">
            <div class="admin-confirm-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 9v4m0 4h.01"></path><path d="M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0z"></path></svg>
            </div>
            <h2 id="admin-confirm-title">تأكيد الحذف</h2>
            <p id="admin-confirm-description">هل أنت متأكد من حذف هذا العنصر؟</p>
            <p class="admin-confirm-item" data-admin-confirm-item hidden></p>
            <div class="admin-confirm-actions">
                <button class="admin-confirm-cancel" type="button" data-admin-confirm-cancel>إلغاء</button>
                <button class="admin-confirm-delete" type="button" data-admin-confirm-delete>نعم، احذف</button>
            </div>
        </dialog>
    </body>
</html>
