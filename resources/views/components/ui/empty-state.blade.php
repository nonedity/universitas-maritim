@props(['title', 'message' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center gap-gutter-sm rounded-md border border-dashed border-outline-variant bg-surface-container-low px-gutter-lg py-section text-center']) }}>
    <span class="material-symbols-outlined text-headline-lg text-on-surface-variant" aria-hidden="true">search_off</span>
    <h2 class="font-headline text-headline-sm text-on-surface">{{ $title }}</h2>
    @if ($message)
        <p class="max-w-md font-body text-body-sm text-on-surface-variant">{{ $message }}</p>
    @endif
</div>
