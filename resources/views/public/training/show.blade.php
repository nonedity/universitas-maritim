@extends('layouts.public')

@section('title', $course['name'].' — Sucky Maritime University')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-section px-gutter-md py-section lg:px-page-margin">
        <div class="flex flex-col gap-gutter-lg">
            <a
                href="{{ route('training.index') }}"
                class="inline-flex items-center gap-1 self-start rounded-sm font-label text-label-lg text-on-primary-container hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Back to Maritime Training</span>
            </a>

            <div class="grid grid-cols-1 items-start gap-gutter-xl lg:grid-cols-12">
                <div class="flex flex-col gap-gutter-lg lg:col-span-7">
                    <header class="flex flex-col gap-gutter-sm">
                        <div>
                            <x-ui.badge tone="secondary">{{ $course['category'] }}</x-ui.badge>
                        </div>
                        <h1 class="text-balance font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">
                            {{ $course['name'] }}
                        </h1>
                        <p class="text-pretty font-body text-body-lg text-on-surface-variant">{{ $course['description'] }}</p>
                    </header>

                    <img
                        src="{{ asset($course['image_path']) }}"
                        alt="{{ $course['name'] }}"
                        class="h-64 w-full rounded-md border border-outline-variant object-cover sm:h-80"
                    >

                    <x-ui.card class="flex flex-col gap-gutter-sm p-gutter-lg">
                        <h2 class="font-headline text-headline-sm text-on-surface">Entry Requirements</h2>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $course['requirements'] }}</p>
                    </x-ui.card>
                </div>

                <x-ui.card tone="secondary" class="flex flex-col gap-gutter-md p-gutter-lg lg:col-span-5">
                    <h2 class="font-headline text-headline-sm text-on-surface">Course Details</h2>

                    <dl class="flex flex-col divide-y divide-outline-variant">
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm first:pt-0">
                            <dt class="font-label text-label-sm uppercase text-on-surface-variant">Category</dt>
                            <dd class="font-body text-body-md text-on-surface">{{ $course['category'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm">
                            <dt class="font-label text-label-sm uppercase text-on-surface-variant">Duration</dt>
                            <dd class="font-mono text-mono-md tabular-nums text-on-surface">{{ $course['duration_days'] }} days</dd>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm last:pb-0">
                            <dt class="font-label text-label-sm uppercase text-on-surface-variant">Certificate</dt>
                            <dd class="font-body text-body-md text-on-surface">{{ $course['certificate'] }}</dd>
                        </div>
                    </dl>

                    <x-ui.button :href="route('schedules.index')" variant="outline">View Vessel Schedule</x-ui.button>
                </x-ui.card>
            </div>
        </div>

        <section class="flex flex-col gap-gutter-lg">
            <x-ui.section-heading
                eyebrow="Fleet Operations"
                title="Related Training Vessel Voyages"
                :link="route('schedules.index')"
                link-label="Full Schedule"
            />

            @if ($schedules->isEmpty())
                <x-ui.empty-state
                    title="No vessel voyages scheduled"
                    message="No training vessel voyages are linked to this course yet. Check the full vessel schedule for other departures."
                />
            @else
                <x-ui.schedule-table :schedules="$schedules" />
            @endif
        </section>
    </div>
@endsection
