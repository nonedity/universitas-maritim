@props(['href' => null, 'variant' => 'primary', 'size' => 'md', 'type' => 'button'])

@php
    $base = 'inline-flex items-center justify-center gap-gutter-sm rounded font-label text-label-lg transition-colors duration-150 ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2';

    $sizes = [
        'sm' => 'px-gutter-md py-gutter-xs',
        'md' => 'px-gutter-lg py-gutter-sm',
    ];

    $variants = [
        'primary' => 'bg-primary text-on-primary hover:opacity-90',
        'secondary' => 'bg-secondary text-on-secondary hover:opacity-90',
        'outline' => 'border border-outline-variant bg-surface-container text-on-surface hover:bg-surface-container-low',
        'danger' => 'bg-error text-on-error hover:opacity-90',
    ];

    $classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
