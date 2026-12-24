@props(['url' => null, 'alt' => 'Current image'])

@if ($url)
    <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm uppercase text-on-surface-variant">Current Image</span>
        <img
            src="{{ $url }}"
            alt="{{ $alt }}"
            class="h-32 w-auto max-w-full rounded border border-outline-variant object-cover"
            loading="lazy"
        >
    </div>
@endif
