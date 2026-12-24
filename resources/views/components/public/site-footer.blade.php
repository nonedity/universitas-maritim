@props(['siteLinks' => []])

@php
    $navigation = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'University Profile', 'route' => 'profile'],
        ['label' => 'News & Updates', 'route' => 'news.index'],
        ['label' => 'Maritime Training', 'route' => 'training.index'],
        ['label' => 'Training Vessel Schedule', 'route' => 'schedules.index'],
    ];
@endphp

<footer class="border-t border-outline-variant bg-on-surface text-surface">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-gutter-xl px-gutter-md py-section sm:grid-cols-2 lg:grid-cols-3 lg:px-page-margin">
        <div class="flex flex-col gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <span class="flex h-8 w-8 items-center justify-center rounded bg-primary text-on-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">anchor</span>
                </span>
                <span class="font-title text-title-lg text-on-primary">Sucky Maritime University</span>
            </div>
            <p class="font-body text-body-sm text-surface-container-high">
                Jl. Pelabuhan Nusantara No. 18, North Jakarta 14310, Indonesia
            </p>
            <p class="font-mono text-mono-sm tabular-nums text-surface-container-high">
                <a href="tel:+622143908810" class="hover:text-on-primary">+62 21 4390 8810</a>
                <span aria-hidden="true">•</span>
                <a href="mailto:info@suckymaritime.ac.id" class="hover:text-on-primary">info@suckymaritime.ac.id</a>
            </p>
        </div>

        <div class="flex flex-col gap-gutter-sm">
            <h2 class="font-title text-title-md text-on-primary">Portal Navigation</h2>
            <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-surface-container-high">
                @foreach ($navigation as $item)
                    @php
                        $url = \Illuminate\Support\Facades\Route::has($item['route']) ? route($item['route']) : '#';
                    @endphp
                    <li>
                        <a href="{{ $url }}" class="hover:text-on-primary">{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="flex flex-col gap-gutter-sm">
            <h2 class="font-title text-title-md text-on-primary">Information Systems</h2>
            <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-surface-container-high">
                @foreach ($siteLinks as $link)
                    <li>
                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-on-primary">
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="border-t border-on-surface-variant py-gutter-md text-center font-body text-body-sm text-surface-container-high">
        © {{ date('Y') }} Sucky Maritime University. All rights reserved.
    </div>
</footer>
