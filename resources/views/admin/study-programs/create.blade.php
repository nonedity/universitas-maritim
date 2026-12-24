@extends('layouts.admin')

@section('title', 'Create Study Program - Krakoa Maritime University')
@section('heading', 'Create Study Program')

@section('content')
    <x-ui.back-link :href="route('admin.study-programs.index')">Back to Study Programs</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.study-programs.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.study-programs._form', ['program' => null])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Create Program</x-ui.button>
                <x-ui.button :href="route('admin.study-programs.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
