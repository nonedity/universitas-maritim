@props(['slides'])

@php
    $slideCount = $slides->count();
@endphp

@if ($slideCount > 0)
    <section class="relative overflow-hidden bg-on-surface" aria-label="Featured highlights">
        <div
            class="relative flex min-h-96 items-center lg:min-h-[520px]"
            x-data="{
                active: 0,
                count: {{ $slideCount }},
                timer: null,
                paused: false,
                init() {
                    this.start();
                },
                destroy() {
                    this.stop();
                },
                canAutoPlay() {
                    return this.count > 1
                        && ! this.paused
                        && ! window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                },
                start() {
                    this.stop();
                    if (! this.canAutoPlay()) {
                        return;
                    }
                    this.timer = setInterval(() => {
                        this.active = (this.active + 1) % this.count;
                    }, 5000);
                },
                stop() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                pause() {
                    this.paused = true;
                    this.stop();
                },
                resume() {
                    this.paused = false;
                    this.start();
                },
                goTo(index) {
                    this.active = (index + this.count) % this.count;
                    this.start();
                }
            }"
            @mouseenter="pause()"
            @mouseleave="resume()"
            @focusin="pause()"
            @focusout="if (! $el.contains($event.relatedTarget)) resume()"
        >
            @foreach ($slides as $index => $slide)
                <div
                    @if ($index > 0) x-cloak @endif
                    x-show="active === {{ $index }}"
                    class="relative flex min-h-96 w-full items-center lg:min-h-[520px]"
                >
                    <img
                        src="{{ \App\Support\ImageUrl::make($slide['image_path']) }}"
                        alt="{{ $slide['title'] }}"
                        class="absolute inset-0 h-full w-full object-cover"
                        @if ($index > 0) loading="lazy" @endif
                    >
                    <div class="absolute inset-0 bg-gradient-to-r from-on-surface/90 via-on-surface/70 to-on-surface/35" aria-hidden="true"></div>

                    <div class="relative z-10 mx-auto w-full max-w-7xl px-gutter-md py-section lg:px-page-margin">
                        <div class="flex max-w-2xl flex-col gap-gutter-md">
                            <h1 class="text-balance font-display text-display-lg-mobile text-on-primary lg:text-display-lg">
                                {{ $slide['title'] }}
                            </h1>
                            <p class="text-pretty font-body text-body-md text-on-primary lg:text-body-lg">
                                {{ $slide['subtitle'] }}
                            </p>
                            <div class="pt-gutter-sm">
                                <x-ui.button :href="$slide['link_url'] ?: '#'">Learn More</x-ui.button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            @if ($slideCount > 1)
                <div class="absolute bottom-4 right-4 z-20 flex items-center gap-gutter-sm lg:bottom-8 lg:right-8">
                    <button
                        type="button"
                        aria-label="Previous slide"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-surface-container/60 bg-surface-container/85 text-on-surface shadow-sm backdrop-blur-md transition-colors duration-150 hover:bg-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                        @click="goTo(active - 1)"
                    >
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_left</span>
                    </button>

                    <div class="flex items-center gap-2 rounded-full bg-on-surface/40 px-3 py-1.5 backdrop-blur-md">
                        @foreach ($slides as $index => $slide)
                            <button
                                type="button"
                                aria-label="Go to slide {{ $index + 1 }}"
                                class="h-2.5 w-2.5 rounded-full transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                :class="active === {{ $index }} ? 'bg-primary' : 'bg-surface-container/60'"
                                :aria-current="active === {{ $index }} ? 'true' : null"
                                @click="goTo({{ $index }})"
                            ></button>
                        @endforeach
                    </div>

                    <button
                        type="button"
                        aria-label="Next slide"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-surface-container/60 bg-surface-container/85 text-on-surface shadow-sm backdrop-blur-md transition-colors duration-150 hover:bg-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                        @click="goTo(active + 1)"
                    >
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_right</span>
                    </button>
                </div>
            @endif
        </div>
    </section>
@endif
