@extends('layouts.admin')

@section('title', 'Edit Vessel Schedule - Krakoa Maritime University')
@section('heading', 'Edit Vessel Schedule')

@section('content')
    <x-ui.back-link :href="route('admin.ship-schedules.index')">Back to Vessel Schedules</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.ship-schedules.update', $shipSchedule) }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.schedules._form', ['shipSchedule' => $shipSchedule])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Save Changes</x-ui.button>
                <x-ui.button :href="route('admin.ship-schedules.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
