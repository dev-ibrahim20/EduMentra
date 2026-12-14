<!doctype html>
<html lang="ar" dir="rtl">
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
    </body>
</html>
