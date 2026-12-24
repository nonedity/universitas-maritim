@extends('layouts.admin')

@section('title', 'Testimonials - Krakoa Maritime University')
@section('heading', 'Testimonials')

@section('content')
    <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Cadet &amp; Alumni Testimonials</h2>
            <p class="font-body text-body-md text-on-surface-variant">Manage testimonial quotes featured on the public portal.</p>
        </div>
        <x-ui.button :href="route('admin.testimonials.create')">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Add Testimonial</span>
        </x-ui.button>
    </div>

    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">
        <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-title text-title-lg text-on-surface">Testimonials</h3>
            <span class="font-mono text-mono-sm tabular-nums text-on-surface-variant">
                Showing {{ $testimonials->count() }} of {{ $testimonials->total() }} records
            </span>
        </div>

        @if ($testimonials->isEmpty())
            <div class="p-gutter-lg">
                <x-ui.empty-state title="No testimonials found" message="Add a testimonial to feature alumni voices on the public portal." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Alumni</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Quote</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Status</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($testimonials as $testimonial)
                            <tr>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex items-center gap-gutter-md">
                                        @if ($testimonial->image_url)
                                            <img src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}" class="h-10 w-10 shrink-0 rounded-full border border-outline-variant object-cover" loading="lazy">
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-title text-title-md text-on-surface">{{ $testimonial->name }}</p>
                                            @if ($testimonial->role)
                                                <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">{{ $testimonial->role }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="max-w-md px-gutter-lg py-gutter-md font-body text-body-sm text-on-surface-variant">
                                    {{ \Illuminate\Support\Str::limit($testimonial->quote, 120) }}
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <x-ui.badge :tone="$testimonial->is_active ? 'primary' : 'neutral'">
                                        {{ $testimonial->is_active ? 'Active' : 'Inactive' }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <x-ui.button :href="route('admin.testimonials.edit', $testimonial)" variant="outline" size="sm">Edit</x-ui.button>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.testimonials.destroy', $testimonial) }}"
                                            x-data
                                            @submit="if (! window.confirm('Delete this testimonial?')) $event.preventDefault()"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <x-ui.button type="submit" variant="danger" size="sm">Delete</x-ui.button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($testimonials->hasPages())
        <div>
            {{ $testimonials->links() }}
        </div>
    @endif
@endsection
