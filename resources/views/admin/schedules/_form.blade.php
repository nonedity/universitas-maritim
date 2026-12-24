<x-ui.form-select
    name="maritime_course_id"
    label="Linked Training Course"
    :options="$courses"
    :selected="$shipSchedule?->maritime_course_id ?? ''"
/>

<x-ui.form-field
    name="ship_name"
    label="Vessel Name"
    :value="$shipSchedule->ship_name ?? ''"
    required
    placeholder="e.g., KM Sucky Nusantara"
/>

<div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
    <x-ui.form-field
        name="departure_port"
        label="Departure Port"
        :value="$shipSchedule->departure_port ?? ''"
        required
        placeholder="e.g., Jakarta"
    />

    <x-ui.form-field
        name="route"
        label="Route"
        :value="$shipSchedule->route ?? ''"
        required
        placeholder="e.g., Jakarta - Surabaya"
    />
</div>

<div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
    <x-ui.form-field
        name="departs_at"
        label="Departure Date & Time"
        type="datetime-local"
        :value="old('departs_at', $shipSchedule?->departs_at?->format('Y-m-d\TH:i'))"
        required
    />

    <x-ui.form-field
        name="returns_at"
        label="Return Date & Time"
        type="datetime-local"
        :value="old('returns_at', $shipSchedule?->returns_at?->format('Y-m-d\TH:i'))"
        required
    />
</div>

<div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
    <x-ui.form-field
        name="quota"
        label="Quota"
        type="number"
        min="1"
        :value="$shipSchedule->quota ?? ''"
        required
        placeholder="e.g., 80"
    />

    <x-ui.form-select
        name="status"
        label="Status"
        :options="[
            \App\Enums\ShipScheduleStatus::Scheduled->value => 'Scheduled',
            \App\Enums\ShipScheduleStatus::Sailing->value => 'Sailing',
            \App\Enums\ShipScheduleStatus::Completed->value => 'Completed',
            \App\Enums\ShipScheduleStatus::Cancelled->value => 'Cancelled',
        ]"
        :selected="$shipSchedule?->status?->value ?? \App\Enums\ShipScheduleStatus::Scheduled->value"
        required
    />
</div>
