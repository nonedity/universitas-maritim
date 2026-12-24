@extends('layouts.admin')

@section('title', 'Create Post - Krakoa Maritime University')
@section('heading', 'Create Post')

@section('content')
    <x-ui.back-link :href="route('admin.posts.index')">Back to Posts</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-3xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.posts._form', ['post' => null])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Create Post</x-ui.button>
                <x-ui.button :href="route('admin.posts.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
