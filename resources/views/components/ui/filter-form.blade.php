@props(['action'])

<form
    method="GET"
    action="{{ $action }}"
    {{ $attributes->merge(['class' => 'flex flex-col gap-gutter-md rounded-md border border-outline-variant bg-surface-container-low p-gutter-lg md:flex-row md:items-end']) }}
>
    {{ $slot }}
</form>
