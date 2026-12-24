<?php

namespace App\Http\Controllers;

use App\Enums\PostType;
use App\Enums\ShipScheduleStatus;
use App\Models\HeroSlide;
use App\Models\MaritimeCourse;
use App\Models\Page;
use App\Models\Post;
use App\Models\ShipSchedule;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestNews = Post::query()
            ->where('type', PostType::News->value)
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $announcements = Post::query()
            ->where('type', PostType::Announcement->value)
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('public.home', [
            'heroSlides' => HeroSlide::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'welcome' => Page::query()->where('key', 'welcome')->firstOrFail(),
            'latestNews' => $latestNews,
            'announcements' => $announcements,
            'featuredCourses' => MaritimeCourse::query()
                ->where('is_published', true)
                ->orderBy('id')
                ->take(3)
                ->get(),
            'upcomingSchedules' => ShipSchedule::query()
                ->whereIn('status', [
                    ShipScheduleStatus::Scheduled->value,
                    ShipScheduleStatus::Sailing->value,
                ])
                ->where('departs_at', '>=', now())
                ->orderBy('departs_at')
                ->orderBy('id')
                ->take(3)
                ->get(),
            'testimonials' => Testimonial::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->take(3)
                ->get(),
        ]);
    }
}
