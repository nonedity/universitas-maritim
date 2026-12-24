@php
    $isEdit = isset($course) && $course !== null;
@endphp

<x-ui.form-field
    name="name"
    label="Course Name"
    :value="$course->name ?? ''"
    required
    placeholder="e.g., Basic Safety Training (BST)"
/>

<div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
    <x-ui.form-field
        name="category"
        label="Category"
        :value="$course->category ?? ''"
        required
        placeholder="e.g., Navigation"
    />

    <x-ui.form-field
        name="duration_days"
        label="Duration (Days)"
        type="number"
        min="1"
        :value="$course->duration_days ?? ''"
        required
        placeholder="e.g., 5"
    />
</div>

<x-ui.form-field
    name="certificate"
    label="Certificate"
    :value="$course->certificate ?? ''"
    placeholder="e.g., STCW A-VI/1"
/>

<x-ui.form-textarea
    name="description"
    label="Description"
    :value="$course->description ?? ''"
    :rows="4"
    required
    placeholder="Describe the training course..."
/>

<x-ui.form-textarea
    name="requirements"
    label="Requirements"
    :value="$course->requirements ?? ''"
    :rows="3"
    placeholder="Admission requirements or participant prerequisites"
/>

<div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <x-ui.form-file
            name="image"
            :label="$isEdit ? 'Replace Image (leave blank to keep current)' : 'Course Image'"
        />
        <p class="font-body text-body-sm text-on-surface-variant">JPG, PNG, or WebP. Maximum 2 MB.</p>
    </div>

    <x-ui.image-preview :url="$course?->image_url" :alt="$course?->name ?? 'Course image'" />
</div>

<div class="flex flex-col gap-gutter-xs">
    <input type="hidden" name="is_published" value="0">
    <label class="inline-flex cursor-pointer items-center gap-gutter-sm">
        <input
            id="is_published"
            name="is_published"
            type="checkbox"
            value="1"
            @checked(old('is_published', $course?->is_published ?? false))
            class="rounded border-outline-variant text-primary focus:ring-primary"
        >
        <span class="font-label text-label-lg text-on-surface">Published on public portal</span>
    </label>
    @error('is_published')
        <p class="font-body text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
