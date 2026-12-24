@extends('layouts.public')

@section('title', $post['title'].' — Sucky Maritime University')

@section('content')
    @php
        $indexRoute = $type === 'news' ? 'news.index' : 'announcements.index';
        $publishedAt = \Illuminate\Support\Carbon::parse($post['published_at']);
    @endphp

    <article class="mx-auto flex max-w-4xl flex-col gap-gutter-lg px-gutter-md py-section lg:px-page-margin">
        <x-ui.back-link :href="route($indexRoute)">
            Back to {{ $singular === 'News' ? 'News' : 'Announcements' }}
        </x-ui.back-link>

        <header class="flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <x-ui.badge :tone="$type === 'news' ? 'primary' : 'secondary'">{{ $singular }}</x-ui.badge>
                <time datetime="{{ $post['published_at'] }}" class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                    {{ $publishedAt->format('M d, Y') }}
                </time>
            </div>
            <h1 class="text-balance font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">{{ $post['title'] }}</h1>
            <p class="text-pretty font-body text-body-lg text-on-surface-variant">{{ $post['excerpt'] }}</p>
        </header>

        <img
            src="{{ \App\Support\ImageUrl::make($post['image_path']) }}"
            alt="{{ $post['title'] }}"
            class="h-64 w-full rounded-md border border-outline-variant object-cover sm:h-96"
        >

        <div class="whitespace-pre-line text-pretty font-body text-body-md text-on-surface">{{ $post['body'] }}</div>
    </article>
@endsection
