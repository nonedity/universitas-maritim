@php
    $isEdit = isset($user) && $user !== null;
@endphp

<x-ui.form-field
    name="name"
    label="Full Name"
    :value="$user->name ?? ''"
    required
    autocomplete="name"
    placeholder="e.g., Rina Kusuma"
/>

<x-ui.form-field
    name="email"
    label="Email Address"
    type="email"
    :value="$user->email ?? ''"
    required
    autocomplete="email"
    placeholder="name@example.test"
/>

<x-ui.form-select
    name="role"
    label="Role"
    :options="[
        \App\Enums\UserRole::Admin->value => 'Admin',
        \App\Enums\UserRole::Editor->value => 'Editor',
    ]"
    :selected="$user?->role?->value ?? \App\Enums\UserRole::Editor->value"
    required
/>

<x-ui.form-field
    name="password"
    :label="$isEdit ? 'New Password (leave blank to keep current)' : 'Password'"
    type="password"
    :required="! $isEdit"
    autocomplete="new-password"
    placeholder="Minimum 8 characters"
/>

<x-ui.form-field
    name="password_confirmation"
    label="Confirm Password"
    type="password"
    :required="! $isEdit"
    autocomplete="new-password"
    placeholder="Repeat the password"
/>
