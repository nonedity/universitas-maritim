@props(['name', 'label', 'accept' => '.jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp'])

<div class="flex flex-col gap-gutter-xs">
    <label for="{{ $name }}" class="font-label text-label-lg text-on-surface">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="file"
        accept="{{ $accept }}"
        {{ $attributes->merge(['class' => 'w-full rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-xs font-body text-body-sm text-on-surface file:mr-gutter-md file:rounded file:border-0 file:bg-primary-container file:px-gutter-md file:py-gutter-xs file:font-label file:text-label-sm file:text-on-primary-container']) }}
    >
    @error($name)
        <p class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
