<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexTrainingRequest;
use App\Models\MaritimeCourse;
use Illuminate\Contracts\View\View;

class MaritimeTrainingController extends Controller
{
    public function index(IndexTrainingRequest $request): View
    {
        $baseQuery = MaritimeCourse::query()->where('is_published', true);

        $total = (clone $baseQuery)->count();

        $categories = (clone $baseQuery)
            ->orderBy('category')
            ->pluck('category')
            ->unique()
            ->values();

        $categoryOptions = ['' => 'All Categories'] + $categories
            ->mapWithKeys(fn (string $category): array => [$category => $category])
            ->all();

        $filters = $request->validated();
        $query = trim((string) ($filters['q'] ?? ''));
        $category = (string) ($filters['category'] ?? '');

        $courses = $baseQuery
            ->when($query !== '', fn ($builder) => $builder->whereLike('name', "%{$query}%"))
            ->when($category !== '', fn ($builder) => $builder->where('category', $category))
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.training.index', [
            'courses' => $courses,
            'total' => $total,
            'query' => $query,
            'category' => $category,
            'categoryOptions' => $categoryOptions,
        ]);
    }

    public function show(string $slug): View
    {
        $course = MaritimeCourse::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('public.training.show', [
            'course' => $course,
            'schedules' => $course->shipSchedules()
                ->orderBy('departs_at')
                ->orderBy('id')
                ->get(),
        ]);
    }
}
