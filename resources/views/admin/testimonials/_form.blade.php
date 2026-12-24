@php
    $isEdit = isset($testimonial) && $testimonial !== null;
@endphp

<x-ui.form-field
    name="name"
    label="Alumni Name"
    :value="$testimonial->name ?? ''"
    required
    placeholder="e.g., Dimas Prasetyo"
/>

<x-ui.form-field
    name="role"
    label="Role / Title"
    :value="$testimonial->role ?? ''"
    placeholder="e.g., Deck Officer, Class of 2021"
/>

<x-ui.form-textarea
    name="quote"
    label="Testimonial Quote"
    :value="$testimonial->quote ?? ''"
    :rows="4"
    required
    placeholder="Write the testimonial..."
/>

<x-ui.form-checkbox
    name="is_active"
    label="Active on public portal"
    :checked="$testimonial?->is_active ?? true"
/>

<div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <x-ui.form-file
            name="photo"
            :label="$isEdit ? 'Replace Photo (leave blank to keep current)' : 'Profile Photo'"
        />
        <p class="font-body text-body-sm text-on-surface-variant">JPG, PNG, or WebP. Maximum 2 MB.</p>
    </div>

    <x-ui.image-preview :url="$testimonial?->image_url" :alt="$testimonial?->name ?? 'Testimonial photo'" />
</div>
