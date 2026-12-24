@php
    $isEdit = isset($program) && $program !== null;
@endphp

<x-ui.form-field
    name="name"
    label="Program Name"
    :value="$program->name ?? ''"
    required
    placeholder="e.g., Nautical Science"
/>

<x-ui.form-field
    name="degree"
    label="Degree"
    :value="$program->degree ?? ''"
    required
    placeholder="e.g., B.Sc."
/>

<x-ui.form-textarea
    name="description"
    label="Description"
    :value="$program->description ?? ''"
    :rows="4"
    required
    placeholder="Describe the study program..."
/>

<div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <x-ui.form-file
            name="image"
            :label="$isEdit ? 'Replace Image (leave blank to keep current)' : 'Program Image'"
        />
        <p class="font-body text-body-sm text-on-surface-variant">JPG, PNG, or WebP. Maximum 2 MB.</p>
    </div>

    <x-ui.image-preview :url="$program?->image_url" :alt="$program?->name ?? 'Study program image'" />
</div>
