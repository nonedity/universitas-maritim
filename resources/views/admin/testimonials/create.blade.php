@extends('layouts.admin')

@section('title', 'Create Testimonial - Krakoa Maritime University')
@section('heading', 'Create Testimonial')

@section('content')
    <x-ui.back-link :href="route('admin.testimonials.index')">Back to Testimonials</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.testimonials._form', ['testimonial' => null])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Create Testimonial</x-ui.button>
                <x-ui.button :href="route('admin.testimonials.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
