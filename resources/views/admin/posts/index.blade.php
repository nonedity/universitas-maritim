@extends('layouts.admin')

@section('title', 'Manage Posts - Krakoa Maritime University')
@section('heading', 'Manage Posts')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">News &amp; Announcements</h2>
            <p class="font-body text-body-md text-on-surface-variant">Create and manage news articles and official announcements for the public portal.</p>
        </div>
        <x-ui.button :href="route('admin.posts.create')">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Add Post</span>
        </x-ui.button>
    </div>

    <form method="GET" action="{{ route('admin.posts.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
        <x-ui.input
            name="q"
            label="Search posts"
            :value="$query"
            placeholder="Search title, excerpt, or body"
            class="flex-1"
        />

        <div class="flex items-center gap-gutter-sm">
            <x-ui.button type="submit">Search</x-ui.button>
            @if ($query !== '')
                <x-ui.button :href="route('admin.posts.index')" variant="outline">Clear</x-ui.button>
            @endif
        </div>
    </form>

    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">
        <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-title text-title-lg text-on-surface">Posts</h3>
            <span class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                Showing {{ $posts->count() }} of {{ $posts->total() }}{{ $query !== '' ? ' matching' : '' }} records
            </span>
        </div>

        @if ($posts->isEmpty())
            <div class="p-gutter-lg">
                <x-ui.empty-state
                    title="No posts found"
                    :message="$query !== '' ? 'No posts matched your search. Try another keyword.' : 'Create the first news article or announcement to get started.'"
                />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Title</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Type</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Author</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Published</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($posts as $post)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md">
                                    <p class="font-title text-title-md text-on-surface">{{ $post->title }}</p>
                                    @if ($post->excerpt)
                                        <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($post->excerpt, 90) }}</p>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <x-ui.badge :tone="$post->type === \App\Enums\PostType::News ? 'primary' : 'secondary'">
                                        {{ ucfirst($post->type->value) }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $post->user?->name }}</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    @if ($post->published_at)
                                        <span class="font-mono text-mono-sm tabular-nums text-on-surface">{{ $post->published_at->format('M d, Y') }}</span>
                                    @else
                                        <x-ui.badge tone="neutral">Draft</x-ui.badge>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <x-ui.button :href="route('admin.posts.edit', $post)" variant="outline" size="sm">Edit</x-ui.button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.posts.destroy', $post) }}"
                                            x-data
                                            @submit="if (! window.confirm('Delete this post?')) $event.preventDefault()"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <x-ui.button type="submit" variant="danger" size="sm">Delete</x-ui.button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($posts->hasPages())
        <div>
            {{ $posts->links() }}
        </div>
    @endif
@endsection
