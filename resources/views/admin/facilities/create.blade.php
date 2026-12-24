@extends('layouts.admin')

@section('title', 'Create Facility - Krakoa Maritime University')
@section('heading', 'Create Facility')

@section('content')
    <x-ui.back-link :href="route('admin.facilities.index')">Back to Facilities</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.facilities.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.facilities._form', ['facility' => null])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Create Facility</x-ui.button>
                <x-ui.button :href="route('admin.facilities.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
