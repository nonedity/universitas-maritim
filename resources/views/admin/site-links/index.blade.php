@extends('layouts.admin')

@section('title', 'Site Links - Krakoa Maritime University')
@section('heading', 'Site Links')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">System Links</h2>
            <p class="font-body text-body-md text-on-surface-variant">Manage footer links to campus systems and partner services.</p>
        </div>
        <x-ui.button :href="route('admin.site-links.create')">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Add Link</span>
        </x-ui.button>
    </div>

    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">
        <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-title text-title-lg text-on-surface">Links</h3>
            <span class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                Showing {{ $links->count() }} of {{ $links->total() }} records
            </span>
        </div>

        @if ($links->isEmpty())
            <div class="p-gutter-lg">
                <x-ui.empty-state title="No site links found" message="Add a link to show it in the public footer." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Label</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">URL</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Order</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($links as $link)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md font-title text-title-md text-on-surface">{{ $link->label }}</td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm text-on-surface-variant">{{ $link->url }}</td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm tabular-nums text-on-surface">{{ $link->sort_order }}</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <x-ui.button :href="route('admin.site-links.edit', $link)" variant="outline" size="sm">Edit</x-ui.button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.site-links.destroy', $link) }}"
                                            x-data
                                            @submit="if (! window.confirm('Delete this site link?')) $event.preventDefault()"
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

    @if ($links->hasPages())
        <div>
            {{ $links->links() }}
        </div>
    @endif
@endsection
