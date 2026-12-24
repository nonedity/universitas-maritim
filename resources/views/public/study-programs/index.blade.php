@extends('layouts.public')

@section('title', 'Study Programs — Krakoa Maritime University')

@section('content')
    <div class="mx-auto flex max-w-7xl flex-col gap-gutter-xl px-gutter-md py-section lg:px-page-margin">
        <x-ui.page-header
            eyebrow="Academics"
            title="Study Programs"
            description="Undergraduate degree programs designed around international maritime standards, simulator practice, and structured onboard sea training."
        />

        <div class="grid grid-cols-1 gap-gutter-lg md:grid-cols-2">
            @foreach ($studyPrograms as $program)
                <x-ui.card :tone="$loop->even ? 'secondary' : 'primary'" class="flex h-full flex-col">
                    <img
                        src="{{ $program->image_url }}"
                        alt="{{ $program->name }}"
                        class="h-48 w-full object-cover"
                        loading="lazy"
                    >
                    <div class="flex flex-1 flex-col gap-gutter-sm p-gutter-lg">
                        <div>
                            <x-ui.badge :tone="$loop->even ? 'primary' : 'secondary'">{{ $program->degree }}</x-ui.badge>
                        </div>
                        <h2 class="font-headline text-headline-sm text-on-surface">{{ $program->name }}</h2>
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $program->description }}</p>
                    </div>
                </x-ui.card>
            @endforeach
        </div>

        @if ($studyPrograms->hasPages())
            <div>
                {{ $studyPrograms->links() }}
            </div>
        @endif
    </div>
@endsection
