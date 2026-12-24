@extends('layouts.admin')

@section('title', 'Edit Page - Krakoa Maritime University')
@section('heading', 'Edit Page')

@section('content')
    <x-ui.back-link :href="route('admin.pages.index')">Back to Site Pages</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.pages._form', ['page' => $page])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Save Changes</x-ui.button>
                <x-ui.button :href="route('admin.pages.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
