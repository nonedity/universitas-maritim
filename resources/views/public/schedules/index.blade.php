@extends('layouts.public')

@section('title', 'Vessel Schedule — Krakoa Maritime University')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section lg:px-page-margin">
        <x-ui.page-header
            eyebrow="Fleet Operations"
            title="Training Vessel Schedule"
            description="Upcoming voyages of the Krakoa Maritime University training fleet. Filter by departure month and voyage status."
        />

        <x-ui.filter-form :action="route('schedules.index')">
            <x-ui.select
                name="month"
                label="Departure Month"
                :options="$monthOptions"
                :selected="$month"
                class="md:w-64"
            />

            <x-ui.select
                name="status"
                label="Status"
                :options="$statusOptions"
                :selected="$status"
                class="md:w-64"
            />

            <div class="flex items-center gap-gutter-sm">
                <x-ui.button type="submit">Apply Filters</x-ui.button>
                @if ($month !== '' || $status !== '')
                    <x-ui.button :href="route('schedules.index')" variant="outline">Reset</x-ui.button>
                @endif
            </div>
        </x-ui.filter-form>

        <p class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
            Showing {{ $schedules->count() }} of {{ $total }} voyages
        </p>

        @if ($schedules->isEmpty())
            <x-ui.empty-state
                title="No voyages found"
                message="No voyages matched the selected month and status. Try clearing the filters to view the full schedule."
            />
        @else
            <x-ui.schedule-table :schedules="$schedules" />
        @endif

        @if ($schedules->hasPages())
            <div>
                {{ $schedules->links() }}
            </div>
        @endif
    </div>
@endsection
