@props(['eyebrow' => null, 'title', 'description' => null])

<header {{ $attributes->merge(['class' => 'flex flex-col gap-gutter-sm']) }}>
    @if ($eyebrow)
        <span class="font-label text-label-sm uppercase text-on-primary-container">{{ $eyebrow }}</span>
    @endif

    <h1 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">{{ $title }}</h1>

    @if ($description)
        <p class="max-w-3xl font-body text-body-md text-on-surface-variant">{{ $description }}</p>
    @endif
</header>
