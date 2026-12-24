@extends('layouts.admin')

@section('title', 'Facilities - Krakoa Maritime University')
@section('heading', 'Facilities')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Campus &amp; Fleet Facilities</h2>
            <p class="font-body text-body-md text-on-surface-variant">Manage maritime facilities displayed on the public portal.</p>
        </div>
        <x-ui.button :href="route('admin.facilities.create')">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Add Facility</span>
        </x-ui.button>
    </div>

    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">
        <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-title text-title-lg text-on-surface">Facilities</h3>
            <span class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                Showing {{ $facilities->count() }} of {{ $facilities->total() }} records
            </span>
        </div>

        @if ($facilities->isEmpty())
            <div class="p-gutter-lg">
                <x-ui.empty-state title="No facilities found" message="Add a facility to showcase it on the public portal." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Facility</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($facilities as $facility)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex items-center gap-gutter-md">
                                        @if ($facility->image_url)
                                            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="h-12 w-20 shrink-0 rounded border border-outline-variant object-cover" loading="lazy">
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-title text-title-md text-on-surface">{{ $facility->name }}</p>
                                            <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->description, 100) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <x-ui.button :href="route('admin.facilities.edit', $facility)" variant="outline" size="sm">Edit</x-ui.button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.facilities.destroy', $facility) }}"
                                            x-data
                                            @submit="if (! window.confirm('Delete this facility?')) $event.preventDefault()"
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

    @if ($facilities->hasPages())
        <div>
            {{ $facilities->links() }}
        </div>
    @endif
@endsection
