@props(['name', 'label', 'options', 'selected' => null, 'required' => false])

<div class="flex flex-col gap-gutter-xs">
    <label for="{{ $name }}" class="font-label text-label-lg text-on-surface">{{ $label }}</label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full rounded border border-outline-variant bg-surface-container px-gutter-md py-gutter-sm font-body text-body-md text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20']) }}
    >
        @foreach ($options as $value => $optionLabel)
            <option value="{{ $value }}" @selected((string) old($name, $selected) === (string) $value)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
