@extends('layouts.admin')

@section('title', 'Edit Hero Slide - Krakoa Maritime University')
@section('heading', 'Edit Hero Slide')

@section('content')
    <x-ui.back-link :href="route('admin.hero-slides.index')">Back to Hero Slides</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.hero-slides.update', $slide) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.hero-slides._form', ['slide' => $slide])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Save Changes</x-ui.button>
                <x-ui.button :href="route('admin.hero-slides.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
