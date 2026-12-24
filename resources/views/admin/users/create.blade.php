@extends('layouts.admin')

@section('title', 'Create User - Krakoa Maritime University')
@section('heading', 'Create User')

@section('content')
    <x-ui.back-link :href="route('admin.users.index')">Back to Users</x-ui.back-link>

    <x-ui.card tone="primary" class="max-w-2xl p-gutter-lg">
        <form method="POST" action="{{ route('admin.users.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            @include('admin.users._form', ['user' => null])

            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <x-ui.button type="submit">Create User</x-ui.button>
                <x-ui.button :href="route('admin.users.index')" variant="outline">Cancel</x-ui.button>
            </div>
        </form>
    </x-ui.card>
@endsection
