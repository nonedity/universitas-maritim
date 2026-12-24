@php
    $user = auth()->user();
    $navItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Manage Posts', 'route' => 'admin.posts.index', 'active' => 'admin.posts.*', 'icon' => 'newspaper'],
    ];

    if ($user->role === \App\Enums\UserRole::Admin) {
        $navItems[] = ['label' => 'Hero Slides', 'route' => 'admin.hero-slides.index', 'active' => 'admin.hero-slides.*', 'icon' => 'view_carousel'];
        $navItems[] = ['label' => 'Study Programs', 'route' => 'admin.study-programs.index', 'active' => 'admin.study-programs.*', 'icon' => 'school'];
        $navItems[] = ['label' => 'Facilities', 'route' => 'admin.facilities.index', 'active' => 'admin.facilities.*', 'icon' => 'apartment'];
        $navItems[] = ['label' => 'Testimonials', 'route' => 'admin.testimonials.index', 'active' => 'admin.testimonials.*', 'icon' => 'format_quote'];
        $navItems[] = ['label' => 'Site Links', 'route' => 'admin.site-links.index', 'active' => 'admin.site-links.*', 'icon' => 'link'];
        $navItems[] = ['label' => 'Site Pages', 'route' => 'admin.pages.index', 'active' => 'admin.pages.*', 'icon' => 'article'];
        $navItems[] = ['label' => 'Maritime Training', 'route' => 'admin.maritime-courses.index', 'active' => 'admin.maritime-courses.*', 'icon' => 'sailing'];
        $navItems[] = ['label' => 'Vessel Schedule', 'route' => 'admin.ship-schedules.index', 'active' => 'admin.ship-schedules.*', 'icon' => 'directions_boat'];
        $navItems[] = ['label' => 'Manage Users', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'group'];
    }

    $nameParts = preg_split('/\s+/', trim($user->name)) ?: [];
    $firstName = $nameParts[0] ?? '';
    $lastName = count($nameParts) > 1 ? $nameParts[count($nameParts) - 1] : '';
    $initials = strtoupper(
        substr($firstName, 0, 1).($lastName !== '' ? substr($lastName, 0, 1) : substr($firstName, 1, 1))
    ) ?: '?';
    $roleLabel = $user->role === \App\Enums\UserRole::Admin ? 'Portal Administrator' : 'Content Editor';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Portal - Krakoa Maritime University')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=PT+Sans:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen bg-surface font-body text-on-surface">
    <aside class="hidden min-h-screen w-64 shrink-0 flex-col justify-between border-r border-outline-variant bg-surface-container lg:sticky lg:top-0 lg:flex lg:h-screen lg:overflow-y-auto">
        <div class="flex flex-col gap-gutter-xl p-gutter-lg">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm">
                <span class="flex h-9 w-9 items-center justify-center rounded bg-primary text-on-primary">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">anchor</span>
                </span>
                <span class="flex flex-col">
                    <span class="font-title text-title-md leading-tight text-on-surface">Krakoa Maritime</span>
                    <span class="font-label text-label-sm text-secondary">Admin Console</span>
                </span>
            </a>

            <nav class="flex flex-col gap-gutter-xs" aria-label="Admin Sidebar">
                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($isActive) aria-current="page" @endif
                        @class([
                            'flex items-center gap-gutter-sm rounded px-gutter-md py-gutter-sm font-label text-label-lg transition-colors duration-150',
                            'bg-primary-container text-on-primary-container' => $isActive,
                            'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' => ! $isActive,
                        ])
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="flex flex-col gap-gutter-sm border-t border-outline-variant p-gutter-lg">
            <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm rounded px-gutter-md py-gutter-xs font-label text-label-lg text-on-surface-variant hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                <span>Public Portal</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-gutter-sm rounded px-gutter-md py-gutter-xs text-left font-label text-label-lg text-error hover:bg-error-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col bg-gradient-to-br from-surface via-surface to-secondary-container/15" x-data="{ mobileNav: false }" @keydown.escape.window="mobileNav = false">
        <header class="flex h-16 items-center justify-between gap-gutter-md border-b border-outline-variant/80 bg-surface-container/85 px-gutter-md backdrop-blur-md lg:px-gutter-xl">
            <div class="flex items-center gap-gutter-sm">
                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded border border-outline-variant bg-surface-container text-on-surface lg:hidden"
                    aria-label="Toggle admin sidebar"
                    aria-controls="admin-mobile-nav"
                    :aria-expanded="mobileNav.toString()"
                    @click="mobileNav = ! mobileNav"
                >
                    <span class="material-symbols-outlined text-title-lg" x-show="! mobileNav" aria-hidden="true">menu</span>
                    <span class="material-symbols-outlined text-title-lg" x-show="mobileNav" x-cloak aria-hidden="true">close</span>
                </button>
                <h1 class="font-headline text-headline-sm text-on-surface">@yield('heading', 'Admin Console')</h1>
            </div>

            <div class="flex items-center gap-gutter-md">
                <div class="hidden text-right sm:block">
                    <p class="font-title text-title-md leading-tight text-on-surface">{{ $user->name }}</p>
                    <p class="font-label text-label-sm text-on-surface-variant">{{ $roleLabel }}</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-secondary font-label text-label-lg text-on-secondary">{{ $initials }}</span>
            </div>
        </header>

        <div id="admin-mobile-nav" x-show="mobileNav" x-cloak class="border-b border-outline-variant bg-surface-container px-gutter-md py-gutter-md lg:hidden">
            <nav class="flex flex-col gap-gutter-xs" aria-label="Mobile Admin Navigation">
                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @click="mobileNav = false"
                        @if ($isActive) aria-current="page" @endif
                        @class([
                            'flex items-center gap-gutter-sm rounded px-gutter-md py-gutter-sm font-label text-label-lg',
                            'bg-primary-container text-on-primary-container' => $isActive,
                            'text-on-surface hover:bg-surface-container-low' => ! $isActive,
                        ])
                    >
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
                <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm rounded px-gutter-md py-gutter-sm font-label text-label-lg text-on-surface hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                    <span>Public Portal</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-gutter-sm rounded px-gutter-md py-gutter-sm text-left font-label text-label-lg text-error hover:bg-error-container">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                        <span>Sign Out</span>
                    </button>
                </form>
            </nav>
        </div>

        <main class="flex flex-1 flex-col gap-gutter-lg p-gutter-md lg:p-gutter-xl">
            @if (session('status'))
                <x-ui.alert>{{ session('status') }}</x-ui.alert>
            @endif

            @if (session('error'))
                <x-ui.alert tone="error">{{ session('error') }}</x-ui.alert>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
