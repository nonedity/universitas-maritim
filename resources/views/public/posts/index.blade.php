@extends('layouts.public')

@section('title', $title.' — Krakoa Maritime University')

@section('content')
    @php
        $indexRoute = $type === 'news' ? 'news.index' : 'announcements.index';
    @endphp

    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section lg:px-page-margin">
        <x-ui.page-header :eyebrow="$eyebrow" :title="$title" :description="$description" />

        <form method="GET" action="{{ route($indexRoute) }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
            <x-ui.input
                name="q"
                label="Search by keyword"
                :value="$query"
                placeholder="Enter a keyword"
                class="flex-1"
            />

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
                    <x-ui.post-card :post="$post" title-tag="h2" />
                @endforeach
            </div>
        @endif

        @if ($posts->hasPages())
            <div>
                {{ $posts->links() }}
            </div>
        @endif
    </div>
@endsection
