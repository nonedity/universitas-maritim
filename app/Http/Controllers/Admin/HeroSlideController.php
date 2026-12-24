<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHeroSlideRequest;
use App\Http\Requests\Admin\UpdateHeroSlideRequest;
use App\Models\HeroSlide;
use App\Services\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class HeroSlideController extends Controller
{
    public function __construct(private readonly ImageStorage $images) {}

    public function index(): View
    {
        return view('admin.hero-slides.index', [
            'slides' => HeroSlide::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.hero-slides.create');
    }

    public function store(StoreHeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'), 'hero-slides');
        }

        HeroSlide::query()->create($data);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slide created successfully.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.edit', [
            'slide' => $heroSlide,
        ]);
    }

    public function update(UpdateHeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        $oldImagePath = $heroSlide->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'), 'hero-slides');
        }

        $heroSlide->update($data);

        if ($request->hasFile('image')) {
            $this->images->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slide updated successfully.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $imagePath = $heroSlide->image_path;

        $heroSlide->delete();

        $this->images->delete($imagePath);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slide deleted successfully.');
    }
}
