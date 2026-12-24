@php
    $pageLabel = match ($page->key) {
        'welcome' => 'Welcome Message',
        'vision_mission' => 'Vision & Mission',
        default => $page->title,
    };
@endphp

<x-ui.form-field
    name="title"
    label="Title"
    :value="$page->title"
    required
    placeholder="Page heading"
/>

<x-ui.form-textarea
    name="body"
    label="Body"
    :value="$page->body"
    :rows="12"
    required
    placeholder="Write the page content..."
/>

<div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <x-ui.form-file
            name="image"
            label="Replace Image (leave blank to keep current)"
        />
        <p class="font-body text-body-sm text-on-surface-variant">JPG, PNG, or WebP. Maximum 2 MB.</p>
    </div>

    <x-ui.image-preview :url="$page->image_url" :alt="$pageLabel" />
</div>
