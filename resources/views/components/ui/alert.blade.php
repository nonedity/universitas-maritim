@props(['tone' => 'success'])

@php
    $tones = [
        'success' => 'border-secondary/30 bg-success-container text-on-success-container',
        'error' => 'border-error/30 bg-error-container text-on-error-container',
        'info' => 'border-info/30 bg-info-container text-on-info-container',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded border px-gutter-md py-gutter-sm font-body text-body-sm '.($tones[$tone] ?? $tones['success'])]) }} role="alert">
    {{ $slot }}
</div>
