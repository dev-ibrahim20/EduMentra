<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    @include('layouts.partials.head')
    <body>
        @include('layouts.partials.nav')

        <main id="main-content">
            @yield('content')
        </main>

        @include('layouts.partials.footer')

        @stack('scripts')
    </body>
</html>
