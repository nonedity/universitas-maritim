@extends('layouts.public')

@section('title', 'University Profile — Sucky Maritime University')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-section px-gutter-md py-section lg:px-page-margin">
        <x-ui.page-header
            eyebrow="University Profile"
            title="About Sucky Maritime University"
            description="A specialized maritime institution uniting academic scholarship, simulator-based training, and sea-time aboard our university training fleet."
        />

        <section class="grid grid-cols-1 items-start gap-gutter-xl lg:grid-cols-12">
            <x-ui.welcome-card :welcome="$welcome" />

            <x-ui.card tone="secondary" class="flex flex-col gap-gutter-md p-gutter-lg lg:col-span-5">
                <img
                    src="{{ \App\Support\ImageUrl::make($visionMission['image_path']) }}"
                    alt="Port overlooking the maritime campus"
                    class="h-44 w-full rounded-md border border-outline-variant object-cover"
                    loading="lazy"
                >
                <span class="font-label text-label-sm uppercase text-secondary">Vision &amp; Mission</span>
                <h2 class="font-headline text-headline-md text-on-surface">{{ $visionMission['title'] }}</h2>
                <p class="whitespace-pre-line text-pretty font-body text-body-sm text-on-surface-variant">{{ $visionMission['body'] }}</p>
            </x-ui.card>
        </section>

        <section class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2">
            <x-ui.card class="flex flex-col items-start gap-gutter-md p-gutter-lg">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-container text-on-primary-container">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                </span>
                <h2 class="font-headline text-headline-sm text-on-surface">Study Programs</h2>
                <p class="font-body text-body-md text-on-surface-variant">
                    Explore {{ $programCount }} degree programs across nautical science, marine engineering, port logistics, and naval architecture.
                </p>
                <x-ui.button :href="route('study-programs.index')" size="sm">View Study Programs</x-ui.button>
            </x-ui.card>

            <x-ui.card tone="secondary" class="flex flex-col items-start gap-gutter-md p-gutter-lg">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary-container text-on-secondary-container">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">directions_boat</span>
                </span>
                <h2 class="font-headline text-headline-sm text-on-surface">Facilities</h2>
                <p class="font-body text-body-md text-on-surface-variant">
                    Learn inside {{ $facilityCount }} specialized maritime facilities, including full-mission simulators, survival training pools, and training vessels.
                </p>
                <x-ui.button :href="route('facilities.index')" variant="secondary" size="sm">Explore Facilities</x-ui.button>
            </x-ui.card>
        </section>
    </div>
@endsection
