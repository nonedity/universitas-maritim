@extends('layouts.admin')

@section('title', 'Manage Users - Krakoa Maritime University')
@section('heading', 'User Management')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">User Accounts</h2>
            <p class="font-body text-body-md text-on-surface-variant">Manage administrators and editors who can access the admin console.</p>
        </div>
        <x-ui.button :href="route('admin.users.create')">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
            <span>Add User</span>
        </x-ui.button>
    </div>

    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">
        <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-title text-title-lg text-on-surface">Accounts</h3>
            <span class="font-mono text-mono-sm tabular-nums text-on-surface-variant">{{ $users->total() }} Records</span>
        </div>

        @if ($users->isEmpty())
            <div class="p-gutter-lg">
                <x-ui.empty-state title="No users found" message="Add an administrator or editor to get started." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Name</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Email</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Role</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Created</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($users as $user)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md font-title text-title-md text-on-surface">{{ $user->name }}</td>
                                <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $user->email }}</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <x-ui.badge :tone="$user->role === \App\Enums\UserRole::Admin ? 'primary' : 'secondary'">
                                        {{ ucfirst($user->role->value) }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm tabular-nums text-on-surface">
                                    {{ $user->created_at?->format('M d, Y') }}
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <x-ui.button :href="route('admin.users.edit', $user)" variant="outline" size="sm">Edit</x-ui.button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.destroy', $user) }}"
                                            x-data
                                            @submit="if (! window.confirm('Delete this user?')) $event.preventDefault()"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <x-ui.button type="submit" variant="danger" size="sm">Delete</x-ui.button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($users->hasPages())
        <div>
            {{ $users->links() }}
        </div>
    @endif
@endsection
