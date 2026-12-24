@props(['name', 'label', 'options', 'selected' => ''])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-gutter-xs']) }}>
    <label for="{{ $name }}" class="font-label text-label-sm uppercase text-on-surface-variant">{{ $label }}</label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        class="w-full rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
    >
        @foreach ($options as $value => $optionLabel)
            <option value="{{ $value }}" @selected((string) $selected === (string) $value)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>
