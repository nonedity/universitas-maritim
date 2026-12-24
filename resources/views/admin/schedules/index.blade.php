@extends('layouts.admin')

@section('title', 'Vessel Schedules - Krakoa Maritime University')
@section('heading', 'Vessel Schedules')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Training Vessel Voyages</h2>
            <p class="font-body text-body-md text-on-surface-variant">Schedule and manage training vessel departures, quotas, and statuses.</p>
        </div>
        <x-ui.button :href="route('admin.ship-schedules.create')">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Add Schedule</span>
        </x-ui.button>
    </div>

    <form method="GET" action="{{ route('admin.ship-schedules.index') }}" role="search" class="flex flex-col gap-gutter-sm sm:flex-row sm:items-end">
        <x-ui.input
            name="month"
            label="Departure Month"
            type="month"
            :value="$month"
            class="sm:w-56"
        />

        <x-ui.select
            name="status"
            label="Status"
            :options="$statusOptions"
            :selected="$status"
            class="sm:w-56"
        />

        <div class="flex items-center gap-gutter-sm">
            <x-ui.button type="submit">Filter</x-ui.button>
            @if ($month !== '' || $status !== '')
                <x-ui.button :href="route('admin.ship-schedules.index')" variant="outline">Clear</x-ui.button>
            @endif
        </div>
    </form>

    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">
        <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-title text-title-lg text-on-surface">Schedules</h3>
            <span class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                Showing {{ $schedules->count() }} of {{ $schedules->total() }} records
            </span>
        </div>

        @if ($schedules->isEmpty())
            <div class="p-gutter-lg">
                <x-ui.empty-state title="No vessel schedules found" message="Create a schedule or adjust your filters." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Vessel</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Course</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Route</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Departure</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Return</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Quota</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Status</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($schedules as $schedule)
                            @php
                                $statusTone = match ($schedule->status) {
                                    \App\Enums\ShipScheduleStatus::Scheduled => 'secondary',
                                    \App\Enums\ShipScheduleStatus::Sailing => 'primary',
                                    \App\Enums\ShipScheduleStatus::Completed => 'neutral',
                                    \App\Enums\ShipScheduleStatus::Cancelled => 'danger',
                                };
                            @endphp
                            <tr>
                                <td class="px-gutter-lg py-gutter-md">
                                    <p class="font-title text-title-md text-on-surface">{{ $schedule->ship_name }}</p>
                                    <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">{{ $schedule->departure_port }}</p>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">
                                    {{ $schedule->maritimeCourse?->name ?? 'General Voyage' }}
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface">{{ $schedule->route }}</td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm tabular-nums text-on-surface">
                                    {{ $schedule->departs_at->format('M d, Y H:i') }}
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm tabular-nums text-on-surface">
                                    {{ $schedule->returns_at->format('M d, Y H:i') }}
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm tabular-nums text-on-surface">{{ $schedule->quota }}</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <x-ui.badge :tone="$statusTone">{{ ucfirst($schedule->status->value) }}</x-ui.badge>
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <x-ui.button :href="route('admin.ship-schedules.edit', $schedule)" variant="outline" size="sm">Edit</x-ui.button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.ship-schedules.destroy', $schedule) }}"
                                            x-data
                                            @submit="if (! window.confirm('Delete this vessel schedule?')) $event.preventDefault()"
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

    @if ($schedules->hasPages())
        <div>
            {{ $schedules->links() }}
        </div>
    @endif
@endsection
