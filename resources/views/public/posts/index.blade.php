@extends('layouts.public')

@section('title', $title.' — Sucky Maritime University')

@section('content')
    @php
        $indexRoute = $type === 'news' ? 'news.index' : 'announcements.index';
        $showRoute = $type === 'news' ? 'news.show' : 'announcements.show';
    @endphp

    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section lg:px-page-margin">
        <x-ui.page-header :eyebrow="$eyebrow" :title="$title" :description="$description" />

        <form method="GET" action="{{ route($indexRoute) }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
            <div class="flex flex-1 flex-col gap-gutter-xs">
                <label for="q" class="font-label text-label-sm uppercase text-on-surface-variant">Search by keyword</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $query }}"
                    placeholder="Enter a keyword"
                    class="w-full rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
            </div>

            <div class="flex items-center gap-gutter-sm">
                <x-ui.button type="submit">Search</x-ui.button>
                @if ($query !== '')
                    <x-ui.button :href="route($indexRoute)" variant="outline">Clear</x-ui.button>
                @endif
            </div>
        </form>

        <p class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
            Showing {{ $posts->count() }} of {{ $total }} {{ $query !== '' ? 'matching ' : '' }}{{ \Illuminate\Support\Str::lower($singular) }} entries
        </p>

        @if ($posts->isEmpty())
            <x-ui.empty-state :title="$emptyTitle" :message="$emptyMessage" />
        @else
            <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-3">
                @foreach ($posts as $post)
                    @php
                        $publishedAt = \Illuminate\Support\Carbon::parse($post['published_at']);
                    @endphp
                    <x-ui.card :href="route($showRoute, $post['slug'])" class="flex h-full flex-col">
                        <img
                            src="{{ asset($post['image_path']) }}"
                            alt="{{ $post['title'] }}"
                            class="h-44 w-full object-cover"
                            loading="lazy"
                        >
                        <div class="flex flex-1 flex-col gap-gutter-sm p-gutter-lg">
                            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                <span class="font-label text-label-sm {{ $type === 'news' ? 'text-primary' : 'text-secondary' }}">{{ $singular }}</span>
                                <time datetime="{{ $post['published_at'] }}" class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                                    {{ $publishedAt->format('M d, Y') }}
                                </time>
                            </div>
                            <h2 class="font-title text-title-lg text-on-surface">{{ $post['title'] }}</h2>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $post['excerpt'] }}</p>
                        </div>
                    </x-ui.card>
                @endforeach
            </div>
        @endif
    </div>
@endsection
