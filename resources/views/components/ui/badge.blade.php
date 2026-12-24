@props(['tone' => 'primary'])

@php
    $tones = [
        'primary' => 'bg-primary-container text-on-primary-container',
        'secondary' => 'bg-secondary-container text-on-secondary-container',
        'neutral' => 'bg-surface-container-high text-on-surface',
        'warning' => 'bg-warning-container text-on-warning-container',
        'danger' => 'bg-error-container text-on-error-container',
    ];

    $classes = 'inline-flex items-center justify-center gap-1 rounded-full px-3 py-1 font-label text-label-sm '.($tones[$tone] ?? $tones['primary']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</span>
