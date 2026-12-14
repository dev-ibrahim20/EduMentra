<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="لوحة إدارة منصة EduMentra التعليمية">
    <title>@yield('title', 'لوحة الإدارة | EduMentra')</title>

    @fonts

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
