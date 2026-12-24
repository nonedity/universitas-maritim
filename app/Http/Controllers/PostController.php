<?php

namespace App\Http\Controllers;

use App\Enums\PostType;
use App\Http\Requests\IndexPostRequest;
use App\Models\Post;
use Illuminate\Contracts\View\View;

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
        $query = trim((string) ($request->validated('q') ?? ''));

        $baseQuery = Post::query()
            ->where('type', $type)
            ->whereNotNull('published_at');

        $total = (clone $baseQuery)->count();

        $posts = $baseQuery
            ->when($query !== '', function ($builder) use ($query): void {
                $builder->where(function ($builder) use ($query): void {
                    $builder->whereLike('title', "%{$query}%")
                        ->orWhereLike('excerpt', "%{$query}%")
                        ->orWhereLike('body', "%{$query}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.posts.index', [
            'type' => $type,
            'posts' => $posts,
            'total' => $total,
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
        $post = Post::query()
            ->where('type', $type)
            ->where('slug', $slug)
            ->whereNotNull('published_at')
            ->firstOrFail();

        $meta = $this->meta($type);

        return view('public.posts.show', [
            'post' => $post,
            'type' => $type,
            'singular' => $meta['singular'],
        ]);
    }

    private function meta(string $type): array
    {
        if ($type === PostType::News->value) {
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
