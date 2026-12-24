@props(['href'])

<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 self-start rounded-sm font-label text-label-lg text-on-primary-container hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary']) }}
>
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
    <span>{{ $slot }}</span>
</a>
