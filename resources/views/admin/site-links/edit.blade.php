@extends('layouts.admin')

@section('title', 'Edit Site Link - Krakoa Maritime University')
@section('heading', 'Edit Site Link')

@section('content')
    <x-ui.back-link :href="route('admin.site-links.index')">Back to Site Links</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-2xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.site-links.update', $siteLink) }}" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.site-links._form', ['siteLink' => $siteLink])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Save Changes</x-ui.button>
                <x-ui.button :href="route('admin.site-links.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
