@props(['href' => null, 'tone' => 'primary', 'interactive' => false])

@php
    $tones = [
        'primary' => 'to-primary-container/20',
        'secondary' => 'to-secondary-container/20',
        'neutral' => 'to-surface-container-low/80',
    ];

    $base = 'overflow-hidden rounded-md border border-outline-variant/80 bg-gradient-to-br from-surface-container/90 via-surface-container/80 shadow-sm backdrop-blur-md';
    $interactiveClasses = ($interactive || $href)
        ? ' transition-all duration-150 ease-state-change hover:border-primary hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary'
        : '';

    $classes = $base.' '.($tones[$tone] ?? $tones['primary']).$interactiveClasses;
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <div {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</div>
@endif
