@extends('layouts.admin')

@section('title', 'Create Hero Slide - Krakoa Maritime University')
@section('heading', 'Create Hero Slide')

@section('content')
    <x-ui.back-link :href="route('admin.hero-slides.index')">Back to Hero Slides</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.hero-slides.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.hero-slides._form', ['slide' => null])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Create Slide</x-ui.button>
                <x-ui.button :href="route('admin.hero-slides.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
