@extends('layouts.admin')

@section('title', 'Create Vessel Schedule - Krakoa Maritime University')
@section('heading', 'Create Vessel Schedule')

@section('content')
    <x-ui.back-link :href="route('admin.ship-schedules.index')">Back to Vessel Schedules</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.ship-schedules.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.schedules._form', ['shipSchedule' => null])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Create Schedule</x-ui.button>
                <x-ui.button :href="route('admin.ship-schedules.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
