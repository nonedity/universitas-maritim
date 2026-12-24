@php
    $isEdit = isset($post) && $post !== null;
    $publishedAt = old('published_at', $isEdit ? $post->published_at?->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i'));
@endphp

<x-ui.form-field
    name="title"
    label="Title"
    :value="$post->title ?? ''"
    required
    placeholder="Enter headline..."
/>

<x-ui.form-select
    name="type"
    label="Type"
    :options="[
        \App\Enums\PostType::News->value => 'News',
        \App\Enums\PostType::Announcement->value => 'Announcement',
    ]"
    :selected="$post?->type?->value ?? \App\Enums\PostType::News->value"
    required
/>

<x-ui.form-textarea
    name="excerpt"
    label="Excerpt"
    :value="$post->excerpt ?? ''"
    :rows="3"
    placeholder="Short summary for listings"
/>

<x-ui.form-textarea
    name="body"
    label="Body"
    :value="$post->body ?? ''"
    :rows="10"
    required
    placeholder="Write the full post content..."
/>

<div class="flex flex-col gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <x-ui.form-file
            name="image"
            :label="$isEdit ? 'Replace Image (leave blank to keep current)' : 'Featured Image'"
        />
        <p class="font-body text-body-sm text-on-surface-variant">JPG, PNG, or WebP. Maximum 2 MB.</p>
    </div>

    <x-ui.image-preview :url="$post?->image_url" :alt="$post?->title ?? 'Post image'" />
</div>

<x-ui.form-field
    name="published_at"
    label="Publish Date"
    type="datetime-local"
    :value="$publishedAt"
/>
<p class="-mt-gutter-sm font-body text-body-sm text-on-surface-variant">Leave the publish date empty to keep the post as a draft.</p>
