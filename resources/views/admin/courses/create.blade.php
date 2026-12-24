@extends('layouts.admin')

@section('title', 'Create Training Course - Krakoa Maritime University')
@section('heading', 'Create Training Course')

@section('content')
    <x-ui.back-link :href="route('admin.maritime-courses.index')">Back to Training Courses</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.maritime-courses.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.courses._form', ['course' => null])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Create Course</x-ui.button>
                <x-ui.button :href="route('admin.maritime-courses.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
