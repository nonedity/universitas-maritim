@extends('layouts.public')

@section('title', 'Vessel Schedule — Sucky Maritime University')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section lg:px-page-margin">
        <x-ui.page-header
            eyebrow="Fleet Operations"
            title="Training Vessel Schedule"
            description="Upcoming voyages of the Sucky Maritime University training fleet. Filter by departure month and voyage status."
        />

        <form
            method="GET"
            action="{{ route('schedules.index') }}"
            class="flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg md:flex-row md:items-end"
        >
            <div class="flex flex-col gap-gutter-xs md:w-64">
                <label for="month" class="font-label text-label-sm uppercase text-on-surface-variant">Departure Month</label>
                <select
                    id="month"
                    name="month"
                    class="w-full rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
                    @foreach ($monthOptions as $value => $label)
                        <option value="{{ $value }}" @selected($month === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-gutter-xs md:w-64">
                <label for="status" class="font-label text-label-sm uppercase text-on-surface-variant">Status</label>
                <select
                    id="status"
                    name="status"
                    class="w-full rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected($status === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-gutter-sm">
                <x-ui.button type="submit">Apply Filters</x-ui.button>
                @if ($month !== '' || $status !== '')
                    <x-ui.button :href="route('schedules.index')" variant="outline">Reset</x-ui.button>
                @endif
            </div>
        </form>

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
    </div>
@endsection
