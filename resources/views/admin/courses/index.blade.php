@extends('layouts.admin')

@section('title', 'Maritime Training - Krakoa Maritime University')
@section('heading', 'Maritime Training')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Training Courses</h2>
            <p class="font-body text-body-md text-on-surface-variant">Manage maritime training programs, categories, and public visibility.</p>
        </div>
        <x-ui.button :href="route('admin.maritime-courses.create')">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Add Course</span>
        </x-ui.button>
    </div>

    <form method="GET" action="{{ route('admin.maritime-courses.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
        <x-ui.input
            name="q"
            label="Search courses"
            :value="$query"
            placeholder="Search by course name"
            class="flex-1"
        />

        <x-ui.select
            name="category"
            label="Category"
            :options="$categoryOptions"
            :selected="$category"
            class="sm:w-56"
        />

        <div class="flex items-center gap-gutter-sm">
            <x-ui.button type="submit">Filter</x-ui.button>
            @if ($query !== '' || $category !== '')
                <x-ui.button :href="route('admin.maritime-courses.index')" variant="outline">Clear</x-ui.button>
            @endif
        </div>
    </form>

    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">
        <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-title text-title-lg text-on-surface">Courses</h3>
            <span class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                Showing {{ $courses->count() }} of {{ $courses->total() }} records
            </span>
        </div>

        @if ($courses->isEmpty())
            <div class="p-gutter-lg">
                <x-ui.empty-state title="No training courses found" message="Create a maritime training course or adjust your filters." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Course</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Category</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Duration</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Status</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($courses as $course)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md">
                                    <p class="font-title text-title-md text-on-surface">{{ $course->name }}</p>
                                    @if ($course->certificate)
                                        <p class="mt-gutter-xs font-mono text-mono-sm text-on-surface-variant">{{ $course->certificate }}</p>
                                    @endif
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <x-ui.badge tone="secondary">{{ $course->category }}</x-ui.badge>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm tabular-nums text-on-surface">{{ $course->duration_days }} days</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <x-ui.badge :tone="$course->is_published ? 'primary' : 'neutral'">
                                        {{ $course->is_published ? 'Published' : 'Draft' }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <x-ui.button :href="route('admin.maritime-courses.edit', $course)" variant="outline" size="sm">Edit</x-ui.button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.maritime-courses.destroy', $course) }}"
                                            x-data
                                            @submit="if (! window.confirm('Delete this training course? Related ship schedules will be kept without a course.')) $event.preventDefault()"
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

    @if ($courses->hasPages())
        <div>
            {{ $courses->links() }}
        </div>
    @endif
@endsection
