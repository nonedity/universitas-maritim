@props(['name', 'label', 'checked' => false])

<div class="flex flex-col gap-gutter-xs">
    <input type="hidden" name="{{ $name }}" value="0">
    <label class="inline-flex cursor-pointer items-center gap-gutter-sm">
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="checkbox"
            value="1"
            @checked(old($name, $checked))
            class="rounded border-outline-variant text-primary focus:ring-primary"
        >
        <span class="font-label text-label-lg text-on-surface">{{ $label }}</span>
    </label>
    @error($name)
        <p class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
