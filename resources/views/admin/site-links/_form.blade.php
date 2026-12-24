<x-ui.form-field
    name="label"
    label="Label"
    :value="$siteLink->label ?? ''"
    required
    placeholder="e.g., SIAKAD"
/>

<x-ui.form-field
    name="url"
    label="URL"
    :value="$siteLink->url ?? ''"
    required
    placeholder="https://siakad.example.ac.id"
/>

<x-ui.form-field
    name="sort_order"
    label="Sort Order"
    type="number"
    min="0"
    :value="$siteLink->sort_order ?? 0"
    required
    placeholder="e.g., 1"
/>
