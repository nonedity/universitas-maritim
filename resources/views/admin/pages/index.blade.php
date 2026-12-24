@extends('layouts.admin')

@section('title', 'Site Pages - Krakoa Maritime University')
@section('heading', 'Site Pages')

@section('content')
    <div class="flex flex-col gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Welcome &amp; Vision-Mission Pages</h2>
            <p class="font-body text-body-md text-on-surface-variant">These pages are fixed in structure and can only be edited, not created or deleted.</p>
        </div>
    </div>

    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">
        <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
            <h3 class="font-title text-title-lg text-on-surface">Pages</h3>
            <span class="font-mono text-mono-sm tabular-nums text-on-surface-variant">{{ $pages->total() }} Records</span>
        </div>

        @if ($pages->isEmpty())
            <div class="p-gutter-lg">
                <x-ui.empty-state title="No pages found" message="Run the page seeder to create the welcome and vision-mission pages." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Page</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Key</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Updated</th>
                            <th scope="col" class="px-gutter-lg py-gutter-sm font-label text-label-sm uppercase text-on-surface-variant">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($pages as $page)
                            @php
                                $pageLabel = match ($page->key) {
                                    'welcome' => 'Welcome Message',
                                    'vision_mission' => 'Vision & Mission',
                                    default => $page->title,
                                };
                            @endphp
                            <tr>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex items-center gap-gutter-md">
                                        @if ($page->image_url)
                                            <img src="{{ $page->image_url }}" alt="{{ $pageLabel }}" class="h-12 w-20 shrink-0 rounded border border-outline-variant object-cover" loading="lazy">
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-title text-title-md text-on-surface">{{ $pageLabel }}</p>
                                            <p class="mt-gutter-xs font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($page->title, 80) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm text-on-surface-variant">{{ $page->key }}</td>
                                <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm tabular-nums text-on-surface">{{ $page->updated_at?->format('M d, Y') }}</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <x-ui.button :href="route('admin.pages.edit', $page)" variant="outline" size="sm">Edit</x-ui.button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($pages->hasPages())
        <div>
            {{ $pages->links() }}
        </div>
    @endif
@endsection
