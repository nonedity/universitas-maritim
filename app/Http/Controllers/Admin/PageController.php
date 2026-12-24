<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePageRequest;
use App\Models\Page;
use App\Services\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PageController extends Controller
{
    public function __construct(private readonly ImageStorage $images) {}

    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::query()
                ->orderBy('key')
                ->paginate(10),
        ]);
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page,
        ]);
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $oldImagePath = $page->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'), 'pages');
        }

        $page->update($data);

        if ($request->hasFile('image')) {
            $this->images->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Page updated successfully.');
    }
}
