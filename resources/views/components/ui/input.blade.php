@props(['name', 'label', 'type' => 'search', 'value' => '', 'placeholder' => ''])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-gutter-xs']) }}>
    <label for="{{ $name }}" class="font-label text-label-sm uppercase text-on-surface-variant">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        class="w-full rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
    >
</div>
