@props(['welcome'])

<x-ui.card {{ $attributes->merge(['class' => 'flex flex-col items-start gap-gutter-lg p-gutter-lg sm:flex-row lg:col-span-7 lg:p-gutter-xl']) }}>
    <img
        src="{{ \App\Support\ImageUrl::make($welcome['image_path']) }}"
        alt="Portrait of the Rector of Sucky Maritime University"
        class="h-28 w-28 shrink-0 rounded-md border border-outline-variant object-cover sm:h-36 sm:w-36"
    >
    <div class="flex flex-col gap-gutter-sm">
        <span class="font-label text-label-sm uppercase text-on-primary-container">Leadership Welcome</span>
        <h2 class="font-headline text-headline-md text-on-surface">{{ $welcome['title'] }}</h2>
        <p class="whitespace-pre-line text-pretty font-body text-body-md text-on-surface-variant">{{ $welcome['body'] }}</p>
    </div>
</x-ui.card>
