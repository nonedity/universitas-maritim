@extends('layouts.admin')

@section('title', 'Admin Dashboard - Krakoa Maritime University')
@section('heading', 'Operations Overview')

@section('content')
    <section class="grid grid-cols-1 gap-gutter-lg sm:grid-cols-2 xl:grid-cols-4">
        <article class="flex flex-col gap-gutter-xs rounded-md border border-outline-variant/80 bg-gradient-to-br from-surface-container/85 via-surface-container/80 to-primary-container/20 p-gutter-lg shadow-sm backdrop-blur-md">
            <span class="font-label text-label-sm text-on-surface-variant">Published News</span>
            <p class="font-headline text-headline-lg tabular-nums text-on-surface">{{ $stats['news'] }}</p>
            <span class="font-body text-body-sm text-secondary">Visible on the public portal</span>
        </article>
        <article class="flex flex-col gap-gutter-xs rounded-md border border-outline-variant/80 bg-gradient-to-br from-surface-container/85 via-surface-container/80 to-secondary-container/20 p-gutter-lg shadow-sm backdrop-blur-md">
            <span class="font-label text-label-sm text-on-surface-variant">Active Training Courses</span>
            <p class="font-headline text-headline-lg tabular-nums text-primary">{{ $stats['courses'] }}</p>
            <span class="font-body text-body-sm text-on-surface-variant">Published maritime programs</span>
        </article>
        <article class="flex flex-col gap-gutter-xs rounded-md border border-outline-variant/80 bg-gradient-to-br from-surface-container/85 via-surface-container/80 to-secondary-container/20 p-gutter-lg shadow-sm backdrop-blur-md">
            <span class="font-label text-label-sm text-on-surface-variant">Upcoming Voyages</span>
            <p class="font-headline text-headline-lg tabular-nums text-secondary">{{ $stats['schedules'] }}</p>
            <span class="font-body text-body-sm text-on-surface-variant">Scheduled and sailing</span>
        </article>
        <article class="flex flex-col gap-gutter-xs rounded-md border border-outline-variant/80 bg-gradient-to-br from-surface-container/85 via-surface-container/80 to-primary-container/20 p-gutter-lg shadow-sm backdrop-blur-md">
            <span class="font-label text-label-sm text-on-surface-variant">Portal Users</span>
            <p class="font-headline text-headline-lg tabular-nums text-on-surface">{{ $stats['users'] }}</p>
            <span class="font-body text-body-sm text-secondary">Administrators and editors</span>
        </article>
    </section>

    <div class="grid grid-cols-1 items-start gap-gutter-xl xl:grid-cols-12">
        <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm xl:col-span-8">
            <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
                <h2 class="font-headline text-headline-sm text-on-surface">Upcoming Vessel Departures</h2>
                <a href="{{ route('schedules.index') }}" class="font-label text-label-lg text-primary hover:underline">Public Schedule</a>
            </div>

            @if ($upcomingSchedules->isEmpty())
                <div class="p-gutter-lg">
                    <x-ui.empty-state title="No upcoming voyages" message="Future training vessel departures will appear here once scheduled." />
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
                                <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @foreach ($upcomingSchedules as $schedule)
                                @php
                                    $statusTone = match ($schedule->status) {
                                        \App\Enums\ShipScheduleStatus::Scheduled => 'secondary',
                                        \App\Enums\ShipScheduleStatus::Sailing => 'primary',
                                        \App\Enums\ShipScheduleStatus::Completed => 'neutral',
                                        \App\Enums\ShipScheduleStatus::Cancelled => 'danger',
                                    };
                                @endphp
                                <tr>
                                    <td class="px-gutter-lg py-gutter-md font-title text-title-md text-on-surface">{{ $schedule->ship_name }}</td>
                                    <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $schedule->maritimeCourse?->name ?? 'General Voyage' }}</td>
                                    <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface">{{ $schedule->route }}</td>
                                    <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm tabular-nums text-on-surface">{{ $schedule->departs_at->format('M d, Y') }}</td>
                                    <td class="px-gutter-lg py-gutter-md">
                                        <x-ui.badge :tone="$statusTone">{{ ucfirst($schedule->status->value) }}</x-ui.badge>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="flex flex-col gap-gutter-md rounded-md border border-outline-variant/80 bg-gradient-to-br from-surface-container/85 via-surface-container/80 to-primary-container/20 p-gutter-lg shadow-sm backdrop-blur-md xl:col-span-4">
            <h2 class="font-headline text-headline-sm text-on-surface">Quick Actions</h2>
            <div class="flex flex-col gap-gutter-sm">
                <x-ui.button :href="route('admin.posts.index')" class="w-full">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">newspaper</span>
                    <span>Manage Posts</span>
                </x-ui.button>
                @if (auth()->user()->role === \App\Enums\UserRole::Admin)
                    <x-ui.button :href="route('admin.maritime-courses.index')" variant="secondary" class="w-full">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
                        <span>Manage Training</span>
                    </x-ui.button>
                    <x-ui.button :href="route('admin.ship-schedules.index')" variant="secondary" class="w-full">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">directions_boat</span>
                        <span>Manage Schedules</span>
                    </x-ui.button>
                    <x-ui.button :href="route('admin.users.index')" variant="outline" class="w-full">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
                        <span>Manage Users</span>
                    </x-ui.button>
                @endif
                <x-ui.button :href="route('schedules.index')" variant="secondary" class="w-full">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">directions_boat</span>
                    <span>View Vessel Schedule</span>
                </x-ui.button>
                <x-ui.button :href="route('home')" variant="outline" class="w-full">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                    <span>View Public Portal</span>
                </x-ui.button>
            </div>
        </section>
    </div>
@endsection
