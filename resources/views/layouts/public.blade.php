<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Krakoa Maritime University')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=PT+Sans:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface font-body text-on-surface antialiased selection:bg-primary-container selection:text-on-primary-container">
    <a href="#main-content" class="sr-only rounded bg-primary px-gutter-md py-gutter-sm font-label text-label-lg text-on-primary focus:not-sr-only focus:absolute focus:left-gutter-md focus:top-gutter-md focus:z-50">
        Skip to main content
    </a>

    <x-public.site-header />

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <x-public.site-footer :site-links="$siteLinks ?? []" />
</body>
</html>
