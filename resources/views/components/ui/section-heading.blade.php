@props(['eyebrow' => null, 'title', 'link' => null, 'linkLabel' => null, 'eyebrowTone' => 'primary'])

@php
    $eyebrowTones = [
        'primary' => 'text-on-primary-container',
        'secondary' => 'text-secondary',
        'accent' => 'text-primary',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-end justify-between gap-gutter-md']) }}>
    <div>
        @if ($eyebrow)
            <span class="font-label text-label-sm uppercase {{ $eyebrowTones[$eyebrowTone] ?? $eyebrowTones['primary'] }}">{{ $eyebrow }}</span>
        @endif
        <h2 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">{{ $title }}</h2>
    </div>

    @if ($link && $linkLabel)
        <a href="{{ $link }}" class="inline-flex items-center gap-1 rounded-sm font-label text-label-lg text-on-primary-container hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
            <span>{{ $linkLabel }}</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
    @endif
</div>
