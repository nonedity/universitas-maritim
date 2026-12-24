<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexTrainingRequest;
use App\Support\SampleData;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class MaritimeTrainingController extends Controller
{
    public function index(IndexTrainingRequest $request): View
    {
        $publishedCourses = collect(SampleData::maritimeCourses())
            ->where('is_published', true)
            ->values();

        $categories = $publishedCourses->pluck('category')->unique()->sort()->values();

        $categoryOptions = ['' => 'All Categories'] + $categories
            ->mapWithKeys(fn (string $category): array => [$category => $category])
            ->all();

        $filters = $request->validated();
        $query = trim((string) ($filters['q'] ?? ''));
        $category = (string) ($filters['category'] ?? '');

        $courses = $publishedCourses;

        if ($query !== '') {
            $courses = $courses->filter(
                fn (array $course): bool => Str::contains(Str::lower($course['name']), Str::lower($query))
            )->values();
        }

        if ($category !== '') {
            $courses = $courses->where('category', $category)->values();
        }

        return view('public.training.index', [
            'courses' => $courses,
            'total' => $publishedCourses->count(),
            'query' => $query,
            'category' => $category,
            'categoryOptions' => $categoryOptions,
        ]);
    }

    public function show(string $slug): View
    {
        $course = collect(SampleData::maritimeCourses())->first(
            fn (array $course): bool => $course['slug'] === $slug && $course['is_published']
        );

        abort_if($course === null, 404);

        $schedules = collect(SampleData::shipSchedules())
            ->where('maritime_course_id', $course['id'])
            ->sortBy('departs_at')
            ->values();

        return view('public.training.show', [
            'course' => $course,
            'schedules' => $schedules,
        ]);
    }
}
