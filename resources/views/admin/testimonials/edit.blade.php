@extends('layouts.admin')

@section('title', 'Edit Testimonial - Krakoa Maritime University')
@section('heading', 'Edit Testimonial')

@section('content')
    <x-ui.back-link :href="route('admin.testimonials.index')">Back to Testimonials</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.testimonials._form', ['testimonial' => $testimonial])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Save Changes</x-ui.button>
                <x-ui.button :href="route('admin.testimonials.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
