<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexPostRequest;
use App\Support\SampleData;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function indexNews(IndexPostRequest $request): View
    {
        return $this->renderIndex($request, 'news');
    }

    public function showNews(string $slug): View
    {
        return $this->renderShow($slug, 'news');
    }

    public function indexAnnouncements(IndexPostRequest $request): View
    {
        return $this->renderIndex($request, 'announcement');
    }

    public function showAnnouncements(string $slug): View
    {
        return $this->renderShow($slug, 'announcement');
    }

    private function renderIndex(IndexPostRequest $request, string $type): View
    {
        $meta = $this->meta($type);

        $allPosts = collect(SampleData::posts())
            ->where('type', $type)
            ->whereNotNull('published_at')
            ->sortByDesc('published_at')
            ->values();

        $query = trim((string) ($request->validated('q') ?? ''));

        $posts = $query === ''
            ? $allPosts
            : $allPosts->filter(function (array $post) use ($query): bool {
                $haystack = Str::lower($post['title'].' '.$post['excerpt'].' '.$post['body']);

                return Str::contains($haystack, Str::lower($query));
            })->values();

        return view('public.posts.index', [
            'type' => $type,
            'posts' => $posts,
            'total' => $allPosts->count(),
            'query' => $query,
            'eyebrow' => $meta['eyebrow'],
            'title' => $meta['title'],
            'description' => $meta['description'],
            'singular' => $meta['singular'],
            'emptyTitle' => $meta['emptyTitle'],
            'emptyMessage' => $meta['emptyMessage'],
        ]);
    }

    private function renderShow(string $slug, string $type): View
    {
        $post = collect(SampleData::posts())->first(
            fn (array $post): bool => $post['slug'] === $slug
                && $post['type'] === $type
                && $post['published_at'] !== null
        );

        abort_if($post === null, 404);

        $meta = $this->meta($type);

        return view('public.posts.show', [
            'post' => $post,
            'type' => $type,
            'singular' => $meta['singular'],
        ]);
    }

    private function meta(string $type): array
    {
        if ($type === 'news') {
            return [
                'eyebrow' => 'Campus Chronicle',
                'title' => 'News & Campus Updates',
                'description' => 'Stories from our campus, training fleet, and maritime research community.',
                'singular' => 'News',
                'emptyTitle' => 'No news articles found',
                'emptyMessage' => 'No news articles matched your search. Try a different keyword.',
            ];
        }

        return [
            'eyebrow' => 'Official Notices',
            'title' => 'Announcements',
            'description' => 'Important academic, fleet, and certification notices for cadets, faculty, and partners.',
            'singular' => 'Announcement',
            'emptyTitle' => 'No announcements found',
            'emptyMessage' => 'No announcements matched your search. Try a different keyword.',
        ];
    }
}
