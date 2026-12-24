@extends('layouts.admin')

@section('title', 'Edit Facility - Krakoa Maritime University')
@section('heading', 'Edit Facility')

@section('content')
    <x-ui.back-link :href="route('admin.facilities.index')">Back to Facilities</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.facilities._form', ['facility' => $facility])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Save Changes</x-ui.button>
                <x-ui.button :href="route('admin.facilities.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
