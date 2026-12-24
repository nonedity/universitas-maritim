@extends('layouts.public')

@section('title', 'Facilities — Krakoa Maritime University')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section lg:px-page-margin">
        <x-ui.page-header
            eyebrow="Campus & Fleet"
            title="Maritime Facilities"
            description="Practical learning environments that mirror real vessel operations, emergency response, and port logistics."
        />

        <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-3">
            @foreach ($facilities as $facility)
                <x-ui.card :tone="$loop->even ? 'secondary' : 'primary'" class="flex h-full flex-col">
                    <img
                        src="{{ $facility->image_url }}"
                        alt="{{ $facility->name }}"
                        class="h-48 w-full object-cover"
                        loading="lazy"
                    >
                    <div class="flex flex-1 flex-col gap-gutter-sm p-gutter-lg">
                        <h2 class="font-headline text-headline-sm text-on-surface">{{ $facility->name }}</h2>
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $facility->description }}</p>
                    </div>
                </x-ui.card>
            @endforeach
        </div>

        @if ($facilities->hasPages())
            <div>
                {{ $facilities->links() }}
            </div>
        @endif
    </div>
@endsection
