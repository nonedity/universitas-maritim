@props(['schedules'])

@php
    $statusTones = [
        'scheduled' => 'secondary',
        'sailing' => 'primary',
        'completed' => 'neutral',
        'cancelled' => 'danger',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'overflow-x-auto rounded-md border border-outline-variant bg-surface-container shadow-sm']) }}>
    <table class="w-full min-w-[840px] border-collapse text-left">
        <thead class="border-b border-outline-variant bg-surface-container-low">
            <tr>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm uppercase text-on-surface-variant">Vessel</th>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm uppercase text-on-surface-variant">Departure Port</th>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm uppercase text-on-surface-variant">Route</th>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm uppercase text-on-surface-variant">Departure</th>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm uppercase text-on-surface-variant">Return</th>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm uppercase text-on-surface-variant">Quota</th>
                <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm uppercase text-on-surface-variant">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
            @foreach ($schedules as $schedule)
                @php
                    $departsAt = \Illuminate\Support\Carbon::parse($schedule['departs_at']);
                    $returnsAt = \Illuminate\Support\Carbon::parse($schedule['returns_at']);
                @endphp
                <tr>
                    <td class="px-gutter-lg py-gutter-md font-title text-title-md text-on-surface">{{ $schedule['ship_name'] }}</td>
                    <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $schedule['departure_port'] }}</td>
                    <td class="whitespace-nowrap px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-variant">{{ $schedule['route'] }}</td>
                    <td class="whitespace-nowrap px-gutter-lg py-gutter-md font-body text-body-md tabular-nums text-on-surface">
                        <time datetime="{{ $schedule['departs_at'] }}">{{ $departsAt->format('M d, Y') }}</time>
                    </td>
                    <td class="whitespace-nowrap px-gutter-lg py-gutter-md font-body text-body-md tabular-nums text-on-surface-variant">
                        <time datetime="{{ $schedule['returns_at'] }}">{{ $returnsAt->format('M d, Y') }}</time>
                    </td>
                    <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm tabular-nums text-on-surface">{{ $schedule['quota'] }}</td>
                    <td class="px-gutter-lg py-gutter-md">
                        <x-ui.badge :tone="$statusTones[$schedule['status']] ?? 'neutral'">{{ ucfirst($schedule['status']) }}</x-ui.badge>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
