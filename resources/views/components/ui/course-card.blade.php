@props(['course', 'href' => null, 'tone' => 'primary', 'badgeTone' => 'secondary', 'titleTag' => 'h3'])

@php
    $url = $href ?? route('training.show', $course['slug']);
    $headingTag = in_array($titleTag, ['h2', 'h3'], true) ? $titleTag : 'h3';
@endphp

<x-ui.card :href="$url" :tone="$tone" class="flex h-full flex-col">
    <img
        src="{{ \App\Support\ImageUrl::make($course['image_path']) }}"
        alt="{{ $course['name'] }}"
        class="h-44 w-full object-cover"
        loading="lazy"
    >
    <div class="flex flex-1 flex-col gap-gutter-sm p-gutter-lg">
        <div>
            <x-ui.badge :tone="$badgeTone">{{ $course['category'] }}</x-ui.badge>
        </div>
        <{{ $headingTag }} class="font-title text-title-lg text-on-surface">{{ $course['name'] }}</{{ $headingTag }}>
        <p class="font-body text-body-sm text-on-surface-variant">
            <span class="font-mono text-mono-sm tabular-nums">{{ $course['duration_days'] }}</span>
            Days &bull; {{ $course['certificate'] }}
        </p>
        <p class="font-body text-body-sm text-on-surface-variant">
            {{ \Illuminate\Support\Str::limit($course['description'], 120) }}
        </p>
    </div>
    <footer class="flex items-center justify-between gap-gutter-sm border-t border-outline-variant px-gutter-lg py-gutter-md">
        <span class="font-label text-label-sm text-secondary">Certificate included</span>
        <span class="inline-flex items-center gap-1 font-label text-label-lg text-on-primary-container">
            <span>View Course</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </span>
    </footer>
</x-ui.card>
