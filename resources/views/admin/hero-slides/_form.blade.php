@php
    $isEdit = isset($slide) && $slide !== null;
@endphp

<x-ui.form-field
    name="title"
    label="Title"
    :value="$slide->title ?? ''"
    required
    placeholder="Headline shown on the hero slide"
/>

<x-ui.form-textarea
    name="subtitle"
    label="Subtitle"
    :value="$slide->subtitle ?? ''"
    :rows="3"
    placeholder="Supporting sentence for the slide"
/>

<x-ui.form-field
    name="link_url"
    label="Link URL"
    :value="$slide->link_url ?? ''"
    placeholder="e.g., /profile or /trainings"
/>

<div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
    <x-ui.form-field
        name="sort_order"
        label="Sort Order"
        type="number"
        min="0"
        :value="$slide->sort_order ?? 0"
        required
        placeholder="e.g., 1"
    />

    <x-ui.form-checkbox
        name="is_active"
        label="Active on public portal"
        :checked="$slide?->is_active ?? true"
    />
</div>

<div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <x-ui.form-file
            name="image"
            :label="$isEdit ? 'Replace Image (leave blank to keep current)' : 'Slide Image'"
        />
        <p class="font-body text-body-sm text-on-surface-variant">JPG, PNG, or WebP. Maximum 2 MB.</p>
    </div>

    <x-ui.image-preview :url="$slide?->image_url" :alt="$slide?->title ?? 'Hero slide image'" />
</div>
