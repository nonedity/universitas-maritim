@php
    $isEdit = isset($facility) && $facility !== null;
@endphp

<x-ui.form-field
    name="name"
    label="Facility Name"
    :value="$facility->name ?? ''"
    required
    placeholder="e.g., Full-Mission Bridge Simulator"
/>

<x-ui.form-textarea
    name="description"
    label="Description"
    :value="$facility->description ?? ''"
    :rows="4"
    required
    placeholder="Describe the facility..."
/>

<div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <x-ui.form-file
            name="image"
            :label="$isEdit ? 'Replace Image (leave blank to keep current)' : 'Facility Image'"
        />
        <p class="font-body text-body-sm text-on-surface-variant">JPG, PNG, or WebP. Maximum 2 MB.</p>
    </div>

    <x-ui.image-preview :url="$facility?->image_url" :alt="$facility?->name ?? 'Facility image'" />
</div>
