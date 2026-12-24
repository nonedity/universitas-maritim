@extends('layouts.public')

@section('title', 'Home — Sucky Maritime University')

@php
    $routeOrHash = static function (string $name, mixed $parameters = []): string {
        return \Illuminate\Support\Facades\Route::has($name) ? route($name, $parameters) : '#';
    };
@endphp

@section('content')
    <x-public.hero-slider :slides="$heroSlides" />

    <section class="mx-auto max-w-7xl px-gutter-md py-section lg:px-page-margin">
        <div class="grid grid-cols-1 items-start gap-gutter-xl lg:grid-cols-12">
            <x-ui.card class="flex flex-col items-start gap-gutter-lg p-gutter-lg sm:flex-row lg:col-span-7 lg:p-gutter-xl">
                <img
                    src="{{ asset($welcome['image_path']) }}"
                    alt="Portrait of the Rector of Sucky Maritime University"
                    class="h-28 w-28 shrink-0 rounded-md border border-outline-variant object-cover sm:h-36 sm:w-36"
                >
                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-sm uppercase text-on-primary-container">Leadership Welcome</span>
                    <h2 class="font-headline text-headline-md text-on-surface">{{ $welcome['title'] }}</h2>
                    <p class="whitespace-pre-line text-pretty font-body text-body-md text-on-surface-variant">{{ $welcome['body'] }}</p>
                </div>
            </x-ui.card>

            <x-ui.card tone="secondary" class="flex flex-col gap-gutter-md p-gutter-lg lg:col-span-5">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <h2 class="font-headline text-headline-sm text-on-surface">Announcements</h2>
                    <x-ui.badge tone="primary" class="min-w-6 tabular-nums">{{ $announcements->count() }}</x-ui.badge>
                </div>

                <ul class="flex flex-col divide-y divide-outline-variant">
                    @foreach ($announcements as $announcement)
                        @php
                            $publishedAt = \Illuminate\Support\Carbon::parse($announcement['published_at']);
                        @endphp
                        <li class="flex flex-col gap-1 py-gutter-sm first:pt-0 last:pb-0">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="font-label text-label-sm text-secondary">Announcement</span>
                                <time datetime="{{ $announcement['published_at'] }}" class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                                    {{ $publishedAt->format('M d, Y') }}
                                </time>
                            </div>
                            <a
                                href="{{ $routeOrHash('announcements.show', $announcement['slug']) }}"
                                class="font-title text-title-md text-on-surface transition-colors duration-150 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                            >
                                {{ $announcement['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        </div>
    </section>

    <section class="border-y border-outline-variant bg-gradient-to-br from-surface-container-low via-primary-container/10 to-secondary-container/15 py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-gutter-lg px-gutter-md lg:px-page-margin">
            <x-ui.section-heading
                eyebrow="Campus Chronicle"
                title="Latest News"
                :link="$routeOrHash('news.index')"
                link-label="All News"
            />

            <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-3">
                @foreach ($latestNews as $post)
                    @php
                        $publishedAt = \Illuminate\Support\Carbon::parse($post['published_at']);
                    @endphp
                    <x-ui.card :href="$routeOrHash('news.show', $post['slug'])" class="flex h-full flex-col">
                        <img
                            src="{{ asset($post['image_path']) }}"
                            alt="{{ $post['title'] }}"
                            class="h-44 w-full object-cover"
                            loading="lazy"
                        >
                        <div class="flex flex-1 flex-col gap-gutter-sm p-gutter-lg">
                            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                <span class="font-label text-label-sm text-primary">News</span>
                                <time datetime="{{ $post['published_at'] }}" class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                                    {{ $publishedAt->format('M d, Y') }}
                                </time>
                            </div>
                            <h3 class="font-title text-title-lg text-on-surface">{{ $post['title'] }}</h3>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $post['excerpt'] }}</p>
                        </div>
                    </x-ui.card>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-outline-variant bg-gradient-to-br from-surface-container-low via-secondary-container/15 to-primary-container/10 py-section">
        <div class="mx-auto flex max-w-7xl flex-col gap-section px-gutter-md lg:px-page-margin">
            <div class="flex flex-col gap-gutter-lg">
                <x-ui.section-heading
                    eyebrow="STCW Short Courses"
                    title="Featured Maritime Training"
                    eyebrow-tone="secondary"
                    :link="$routeOrHash('training.index')"
                    link-label="All Courses"
                />

                <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-3">
                    @foreach ($featuredCourses as $course)
                        @php
                            $tone = $loop->even ? 'secondary' : 'primary';
                            $badgeTone = $loop->even ? 'primary' : 'secondary';
                        @endphp
                        <x-ui.card :tone="$tone" class="flex h-full flex-col justify-between gap-gutter-md p-gutter-lg">
                            <div class="flex flex-col gap-gutter-sm">
                                <div>
                                    <x-ui.badge :tone="$badgeTone">{{ $course['category'] }}</x-ui.badge>
                                </div>
                                <h3 class="font-title text-title-lg text-on-surface">{{ $course['name'] }}</h3>
                                <p class="font-body text-body-sm text-on-surface-variant">
                                    <span class="font-mono text-mono-sm tabular-nums">{{ $course['duration_days'] }}</span>
                                    Days • {{ $course['certificate'] }}
                                </p>
                                <p class="font-body text-body-sm text-on-surface-variant">
                                    {{ \Illuminate\Support\Str::limit($course['description'], 120) }}
                                </p>
                            </div>
                            <footer class="flex items-center justify-between gap-gutter-sm border-t border-outline-variant pt-gutter-sm">
                                <span class="font-label text-label-sm text-secondary">Certificate included</span>
                                <x-ui.button :href="$routeOrHash('training.show', $course['slug'])" size="sm">View Course</x-ui.button>
                            </footer>
                        </x-ui.card>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col gap-gutter-lg">
                <x-ui.section-heading
                    eyebrow="Fleet Operations"
                    title="Upcoming Training Vessel Voyages"
                    :link="$routeOrHash('schedules.index')"
                    link-label="Full Schedule"
                />

                <x-ui.schedule-table :schedules="$upcomingSchedules" />
            </div>
        </div>
    </section>

    <section class="mx-auto flex max-w-7xl flex-col gap-gutter-lg px-gutter-md py-section lg:px-page-margin">
        <x-ui.section-heading eyebrow="Alumni Voices" title="Cadet & Alumni Testimonials" />

        <div class="grid grid-cols-1 items-stretch gap-gutter-lg md:grid-cols-3">
            @foreach ($testimonials as $testimonial)
                @php
                    $tone = $loop->even ? 'secondary' : 'primary';
                @endphp
                <x-ui.card :tone="$tone" class="flex h-full flex-col justify-between gap-gutter-md p-gutter-lg">
                    <blockquote class="text-pretty font-body text-body-md text-on-surface">
                        “{{ $testimonial['quote'] }}”
                    </blockquote>
                    <footer class="flex items-center gap-gutter-sm border-t border-outline-variant pt-gutter-sm">
                        <img
                            src="{{ asset($testimonial['photo_path']) }}"
                            alt="Portrait of {{ $testimonial['name'] }}"
                            class="h-10 w-10 shrink-0 rounded-full border border-outline-variant object-cover"
                            loading="lazy"
                        >
                        <div>
                            <p class="font-title text-title-md text-on-surface">{{ $testimonial['name'] }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $testimonial['role'] }}</p>
                        </div>
                    </footer>
                </x-ui.card>
            @endforeach
        </div>
    </section>
@endsection
