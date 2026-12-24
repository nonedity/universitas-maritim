@props(['name', 'label', 'type' => 'text', 'value' => '', 'required' => false, 'autocomplete' => null, 'placeholder' => ''])

<div class="flex flex-col gap-gutter-xs">
    <label for="{{ $name }}" class="font-label text-label-lg text-on-surface">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @if ($required) required @endif
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'w-full rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20']) }}
    >
    @error($name)
        <p class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
