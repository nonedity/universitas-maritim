@extends('layouts.admin')

@section('title', 'Hero Slides - Krakoa Maritime University')
@section('heading', 'Hero Slides')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Homepage Hero Slides</h2>
            <p class="font-body text-body-md text-on-surface-variant">Manage the featured slides shown at the top of the public homepage.</p>
        </div>
        <x-ui.button :href="route('admin.hero-slides.create')">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Add Slide</span>
        </x-ui.button>
    </div>

    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">
        <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-title text-title-lg text-on-surface">Slides</h3>
            <span class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                Showing {{ $slides->count() }} of {{ $slides->total() }} records
            </span>
        </div>

        @if ($slides->isEmpty())
            <div class="p-gutter-lg">
                <x-ui.empty-state title="No hero slides found" message="Add a slide to feature key highlights on the public homepage." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Slide</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Order</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Status</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($slides as $slide)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex items-center gap-gutter-md">
                                        @if ($slide->image_url)
                                            <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="h-12 w-20 shrink-0 rounded border border-outline-variant object-cover" loading="lazy">
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-title text-title-md text-on-surface">{{ $slide->title }}</p>
                                            @if ($slide->link_url)
                                                <p class="mt-gutter-xs font-mono text-mono-sm text-on-surface-variant">{{ $slide->link_url }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm tabular-nums text-on-surface">{{ $slide->sort_order }}</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <x-ui.badge :tone="$slide->is_active ? 'primary' : 'neutral'">
                                        {{ $slide->is_active ? 'Active' : 'Inactive' }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <x-ui.button :href="route('admin.hero-slides.edit', $slide)" variant="outline" size="sm">Edit</x-ui.button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.hero-slides.destroy', $slide) }}"
                                            x-data
                                            @submit="if (! window.confirm('Delete this hero slide?')) $event.preventDefault()"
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

    @if ($slides->hasPages())
        <div>
            {{ $slides->links() }}
        </div>
    @endif
@endsection
