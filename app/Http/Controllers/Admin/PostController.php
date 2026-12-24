<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Http\Requests\IndexPostRequest;
use App\Models\Post;
use App\Services\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PostController extends Controller
{
    public function __construct(private readonly ImageStorage $images) {}

    public function index(IndexPostRequest $request): View
    {
        $query = trim((string) ($request->validated('q') ?? ''));

        $posts = Post::query()
            ->with('user')
            ->when($query !== '', function ($queryBuilder) use ($query): void {
                $queryBuilder->where(function ($nested) use ($query): void {
                    $nested->whereLike('title', '%'.$query.'%')
                        ->orWhereLike('excerpt', '%'.$query.'%')
                        ->orWhereLike('body', '%'.$query.'%');
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'query' => $query,
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.create');
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'), 'posts');
        }

        $request->user()->posts()->create($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Post created successfully.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', [
            'post' => $post,
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $oldImagePath = $post->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'), 'posts');
        }

        $post->update($data);

        if ($request->hasFile('image')) {
            $this->images->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Post updated successfully.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $imagePath = $post->image_path;

        $post->delete();

        $this->images->delete($imagePath);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Post deleted successfully.');
    }
}
