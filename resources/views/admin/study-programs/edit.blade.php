@extends('layouts.admin')

@section('title', 'Edit Study Program - Krakoa Maritime University')
@section('heading', 'Edit Study Program')

@section('content')
    <x-ui.back-link :href="route('admin.study-programs.index')">Back to Study Programs</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.study-programs.update', $program) }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.study-programs._form', ['program' => $program])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Save Changes</x-ui.button>
                <x-ui.button :href="route('admin.study-programs.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
