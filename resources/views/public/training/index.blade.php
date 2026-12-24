@extends('layouts.public')

@section('title', 'Maritime Training — Sucky Maritime University')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section lg:px-page-margin">
        <x-ui.page-header
            eyebrow="STCW Short Courses"
            title="Maritime Training"
            description="Certified short courses for cadets, active seafarers, and offshore personnel, delivered in our simulators and survival training complex."
        />

        <form
            method="GET"
            action="{{ route('training.index') }}"
            class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg md:flex-row md:items-end"
        >
            <div class="flex flex-1 flex-col gap-gutter-xs">
                <label for="q" class="font-label text-label-sm uppercase text-on-surface-variant">Course Name</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $query }}"
                    placeholder="Search course name"
                    class="w-full rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
            </div>

            <div class="flex flex-col gap-gutter-xs md:w-64">
                <label for="category" class="font-label text-label-sm uppercase text-on-surface-variant">Category</label>
                <select
                    id="category"
                    name="category"
                    class="w-full rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
                    @foreach ($categoryOptions as $value => $label)
                        <option value="{{ $value }}" @selected($category === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-gutter-sm">
                <x-ui.button type="submit">Apply Filters</x-ui.button>
                @if ($query !== '' || $category !== '')
                    <x-ui.button :href="route('training.index')" variant="outline">Reset</x-ui.button>
                @endif
            </div>
        </form>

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
                    <x-ui.card
                        :href="route('training.show', $course['slug'])"
                        :tone="$loop->even ? 'secondary' : 'primary'"
                        class="flex h-full flex-col"
                    >
                        <img
                            src="{{ asset($course['image_path']) }}"
                            alt="{{ $course['name'] }}"
                            class="h-44 w-full object-cover"
                            loading="lazy"
                        >
                        <div class="flex flex-1 flex-col gap-gutter-sm p-gutter-lg">
                            <div>
                                <x-ui.badge :tone="$loop->even ? 'primary' : 'secondary'">{{ $course['category'] }}</x-ui.badge>
                            </div>
                            <h2 class="font-title text-title-lg text-on-surface">{{ $course['name'] }}</h2>
                            <p class="font-body text-body-sm text-on-surface-variant">
                                <span class="font-mono text-mono-sm tabular-nums">{{ $course['duration_days'] }}</span>
                                Days &bull; {{ $course['certificate'] }}
                            </p>
                            <p class="font-body text-body-sm text-on-surface-variant">
                                {{ \Illuminate\Support\Str::limit($course['description'], 120) }}
                            </p>
                        </div>
                        <footer class="flex items-center justify-between gap-gutter-sm border-t border-outline-variant px-gutter-lg py-gutter-md">
                            <span class="font-label text-label-sm text-secondary">Certificate included</span>
                            <span class="inline-flex items-center gap-1 font-label text-label-lg text-on-primary-container">
                                <span>View Course</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </span>
                        </footer>
                    </x-ui.card>
                @endforeach
            </div>
        @endif
    </div>
@endsection
