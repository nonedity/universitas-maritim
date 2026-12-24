@extends('layouts.admin')

@section('title', 'Study Programs - Krakoa Maritime University')
@section('heading', 'Study Programs')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Academic Programs</h2>
            <p class="font-body text-body-md text-on-surface-variant">Manage undergraduate study programs shown on the public portal.</p>
        </div>
        <x-ui.button :href="route('admin.study-programs.create')">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Add Program</span>
        </x-ui.button>
    </div>

    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">
        <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-title text-title-lg text-on-surface">Programs</h3>
            <span class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                Showing {{ $programs->count() }} of {{ $programs->total() }} records
            </span>
        </div>

        @if ($programs->isEmpty())
            <div class="p-gutter-lg">
                <x-ui.empty-state title="No study programs found" message="Add a study program to display it on the public portal." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Program</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Degree</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Slug</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($programs as $program)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex items-center gap-gutter-md">
                                        @if ($program->image_url)
                                            <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="h-12 w-20 shrink-0 rounded border border-outline-variant object-cover" loading="lazy">
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-title text-title-md text-on-surface">{{ $program->name }}</p>
                                            <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($program->description, 80) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <x-ui.badge tone="secondary">{{ $program->degree }}</x-ui.badge>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm text-on-surface-variant">{{ $program->slug }}</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <x-ui.button :href="route('admin.study-programs.edit', $program)" variant="outline" size="sm">Edit</x-ui.button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.study-programs.destroy', $program) }}"
                                            x-data
                                            @submit="if (! window.confirm('Delete this study program?')) $event.preventDefault()"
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

    @if ($programs->hasPages())
        <div>
            {{ $programs->links() }}
        </div>
    @endif
@endsection
