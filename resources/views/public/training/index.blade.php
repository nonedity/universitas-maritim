@extends('layouts.public')

@section('title', 'Maritime Training — Krakoa Maritime University')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section lg:px-page-margin">
        <x-ui.page-header
            eyebrow="STCW Short Courses"
            title="Maritime Training"
            description="Certified short courses for cadets, active seafarers, and offshore personnel, delivered in our simulators and survival training complex."
        />

        <x-ui.filter-form :action="route('training.index')">
            <x-ui.input
                name="q"
                label="Course Name"
                :value="$query"
                placeholder="Search course name"
                class="flex-1"
            />

            <x-ui.select
                name="category"
                label="Category"
                :options="$categoryOptions"
                :selected="$category"
                class="md:w-64"
            />

            <div class="flex items-center gap-gutter-sm">
                <x-ui.button type="submit">Apply Filters</x-ui.button>
                @if ($query !== '' || $category !== '')
                    <x-ui.button :href="route('training.index')" variant="outline">Reset</x-ui.button>
                @endif
            </div>
        </x-ui.filter-form>

        <p class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
            Showing {{ $courses->count() }} of {{ $total }} courses
        </p>

        @if ($courses->isEmpty())
            <x-ui.empty-state
                title="No courses found"
                message="No training courses matched your search and category filter. Try a different keyword or reset the filters."
            />
        @else
            <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-3">
                @foreach ($courses as $course)
                    <x-ui.course-card
                        :course="$course"
                        :tone="$loop->even ? 'secondary' : 'primary'"
                        :badge-tone="$loop->even ? 'primary' : 'secondary'"
                        title-tag="h2"
                    />
                @endforeach
            </div>
        @endif

        @if ($courses->hasPages())
            <div>
                {{ $courses->links() }}
            </div>
        @endif
    </div>
@endsection
