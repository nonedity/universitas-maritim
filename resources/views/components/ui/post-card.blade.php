@props(['post', 'href' => null, 'titleTag' => 'h3'])

@php
    $isNews = $post['type'] === 'news';
    $url = $href ?? route($isNews ? 'news.show' : 'announcements.show', $post['slug']);
    $publishedAt = \Illuminate\Support\Carbon::parse($post['published_at']);
    $headingTag = in_array($titleTag, ['h2', 'h3'], true) ? $titleTag : 'h3';
@endphp

<x-ui.card :href="$url" class="flex h-full flex-col">
    <img
        src="{{ \App\Support\ImageUrl::make($post['image_path']) }}"
        alt="{{ $post['title'] }}"
        class="h-44 w-full object-cover"
        loading="lazy"
    >
    <div class="flex flex-1 flex-col gap-gutter-sm p-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-sm {{ $isNews ? 'text-primary' : 'text-secondary' }}">
                {{ $isNews ? 'News' : 'Announcement' }}
            </span>
            <time datetime="{{ $post['published_at'] }}" class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                {{ $publishedAt->format('M d, Y') }}
            </time>
        </div>
        <{{ $headingTag }} class="font-title text-title-lg text-on-surface">{{ $post['title'] }}</{{ $headingTag }}>
        <p class="font-body text-body-sm text-on-surface-variant">{{ $post['excerpt'] }}</p>
    </div>
</x-ui.card>
