<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMaritimeCourseRequest;
use App\Http\Requests\Admin\UpdateMaritimeCourseRequest;
use App\Http\Requests\IndexTrainingRequest;
use App\Models\MaritimeCourse;
use App\Services\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class MaritimeCourseController extends Controller
{
    public function __construct(private readonly ImageStorage $images) {}

    public function index(IndexTrainingRequest $request): View
    {
        $filters = $request->validated();
        $query = trim((string) ($filters['q'] ?? ''));
        $category = trim((string) ($filters['category'] ?? ''));

        $courses = MaritimeCourse::query()
            ->when($query !== '', fn ($builder) => $builder->whereLike('name', '%'.$query.'%'))
            ->when($category !== '', fn ($builder) => $builder->where('category', $category))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categories = MaritimeCourse::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('admin.courses.index', [
            'courses' => $courses,
            'query' => $query,
            'category' => $category,
            'categoryOptions' => ['' => 'All Categories'] + $categories
                ->mapWithKeys(fn (string $value): array => [$value => $value])
                ->all(),
        ]);
    }

    public function create(): View
    {
        return view('admin.courses.create');
    }

    public function store(StoreMaritimeCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'), 'courses');
        }

        MaritimeCourse::query()->create($data);

        return redirect()
            ->route('admin.maritime-courses.index')
            ->with('status', 'Training course created successfully.');
    }

    public function edit(MaritimeCourse $maritimeCourse): View
    {
        return view('admin.courses.edit', [
            'course' => $maritimeCourse,
        ]);
    }

    public function update(UpdateMaritimeCourseRequest $request, MaritimeCourse $maritimeCourse): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);
        $data['is_published'] = $request->boolean('is_published');

        $oldImagePath = $maritimeCourse->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->images->store($request->file('image'), 'courses');
        }

        $maritimeCourse->update($data);

        if ($request->hasFile('image')) {
            $this->images->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.maritime-courses.index')
            ->with('status', 'Training course updated successfully.');
    }

    public function destroy(MaritimeCourse $maritimeCourse): RedirectResponse
    {
        $imagePath = $maritimeCourse->image_path;

        $maritimeCourse->delete();

        $this->images->delete($imagePath);

        return redirect()
            ->route('admin.maritime-courses.index')
            ->with('status', 'Training course deleted successfully.');
    }
}
