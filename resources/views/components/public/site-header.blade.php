@php
    $links = [
        ['label' => 'Home', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Profile', 'route' => 'profile', 'active' => 'profile'],
        ['label' => 'News', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'Maritime Training', 'route' => 'training.index', 'active' => 'training.*'],
        ['label' => 'Vessel Schedule', 'route' => 'schedules.index', 'active' => 'schedules.*'],
    ];
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-40 border-b border-outline-variant bg-surface-container">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-gutter-md px-gutter-md lg:px-page-margin">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-gutter-sm">
            <span class="flex h-9 w-9 items-center justify-center rounded bg-primary text-on-primary">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">anchor</span>
            </span>
            <span class="flex flex-col">
                <span class="font-title text-title-md leading-tight text-on-surface">Krakoa Maritime</span>
                <span class="font-label text-label-sm text-on-surface-variant">University Portal</span>
            </span>
        </a>

        <nav class="hidden items-center gap-gutter-lg lg:flex" aria-label="Primary Navigation">
            @foreach ($links as $link)
                @php
                    $url = \Illuminate\Support\Facades\Route::has($link['route']) ? route($link['route']) : '#';
                    $isActive = request()->routeIs($link['active']);
                @endphp
                <a
                    href="{{ $url }}"
                    @if ($isActive) aria-current="page" @endif
                    @class([
                        'py-1 font-label text-label-lg transition-colors duration-150 ease-state-change',
                        'border-b-2 border-primary text-primary' => $isActive,
                        'text-on-surface-variant hover:text-primary' => ! $isActive,
                    ])
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm">
            @if (\Illuminate\Support\Facades\Route::has('login'))
                <a href="{{ route('login') }}" class="hidden items-center justify-center gap-gutter-xs rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-xs font-label text-label-lg text-on-surface transition-colors duration-150 hover:bg-surface-container-low sm:inline-flex">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                    <span>Admin Portal</span>
                </a>
            @endif

            <button
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded border border-outline-variant bg-surface-container text-on-surface transition-colors duration-150 hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:hidden"
                aria-controls="mobile-navigation"
                :aria-expanded="open.toString()"
                :aria-label="open ? 'Close navigation menu' : 'Open navigation menu'"
                @click="open = ! open"
            >
                <span class="material-symbols-outlined text-title-lg" x-show="! open" aria-hidden="true">menu</span>
                <span class="material-symbols-outlined text-title-lg" x-show="open" x-cloak aria-hidden="true">close</span>
            </button>
        </div>
    </div>

    <div id="mobile-navigation" x-show="open" x-cloak x-transition.origin.top class="border-t border-outline-variant bg-surface-container px-gutter-md py-gutter-md lg:hidden">
        <nav class="flex flex-col gap-gutter-sm" aria-label="Mobile Navigation">
            @foreach ($links as $link)
                @php
                    $url = \Illuminate\Support\Facades\Route::has($link['route']) ? route($link['route']) : '#';
                    $isActive = request()->routeIs($link['active']);
                @endphp
                <a
                    href="{{ $url }}"
                    @click="open = false"
                    @if ($isActive) aria-current="page" @endif
                    @class([
                        'rounded px-gutter-md py-gutter-sm font-label text-label-lg transition-colors duration-150',
                        'bg-primary-container text-on-primary-container' => $isActive,
                        'text-on-surface hover:bg-surface-container-low' => ! $isActive,
                    ])
                >
                    {{ $link['label'] }}
                </a>
            @endforeach

            @if (\Illuminate\Support\Facades\Route::has('login'))
                <a href="{{ route('login') }}" @click="open = false" class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs rounded border border-outline-variant px-gutter-md py-gutter-sm text-center font-label text-label-lg text-on-surface">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                    <span>Admin Portal</span>
                </a>
            @endif
        </nav>
    </div>
</header>
