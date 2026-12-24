@vite([
    'resources/css/web/bootstrap.min.css',
    'resources/css/web/all.min.css',
    'resources/css/web/index.css',
    'resources/js/web/bootstrap.bundle.min.js',
    'resources/js/web/index.js',
    'resources/js/web/visit-tracker.js',
])
<meta name="visit-tracker-url" content="{{ route('frontend.track.click') }}">
<meta name="visit-tracker-token" content="{{ csrf_token() }}">
