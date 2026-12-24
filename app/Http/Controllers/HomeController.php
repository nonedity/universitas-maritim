<?php

namespace App\Http\Controllers;

use App\Support\SampleData;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $posts = collect(SampleData::posts())->whereNotNull('published_at');

        $heroSlides = collect(SampleData::heroSlides())
            ->where('is_active', true)
            ->sortBy('sort_order')
            ->values();

        $latestNews = $posts
            ->where('type', 'news')
            ->sortByDesc('published_at')
            ->take(3)
            ->values();

        $announcements = $posts
            ->where('type', 'announcement')
            ->sortByDesc('published_at')
            ->take(3)
            ->values();

        $featuredCourses = collect(SampleData::maritimeCourses())
            ->where('is_published', true)
            ->take(3)
            ->values();

        $upcomingSchedules = collect(SampleData::shipSchedules())
            ->whereIn('status', ['scheduled', 'sailing'])
            ->sortBy('departs_at')
            ->take(3)
            ->values();

        $testimonials = collect(SampleData::testimonials())
            ->where('is_active', true)
            ->take(3)
            ->values();

        return view('public.home', [
            'heroSlides' => $heroSlides,
            'welcome' => SampleData::welcomePage(),
            'latestNews' => $latestNews,
            'announcements' => $announcements,
            'featuredCourses' => $featuredCourses,
            'upcomingSchedules' => $upcomingSchedules,
            'testimonials' => $testimonials,
        ]);
    }
}
