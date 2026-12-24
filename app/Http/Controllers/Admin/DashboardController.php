<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostType;
use App\Enums\ShipScheduleStatus;
use App\Http\Controllers\Controller;
use App\Models\MaritimeCourse;
use App\Models\Post;
use App\Models\ShipSchedule;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'news' => Post::query()
                    ->where('type', PostType::News->value)
                    ->whereNotNull('published_at')
                    ->count(),
                'courses' => MaritimeCourse::query()
                    ->where('is_published', true)
                    ->count(),
                'schedules' => ShipSchedule::query()
                    ->whereIn('status', [
                        ShipScheduleStatus::Scheduled->value,
                        ShipScheduleStatus::Sailing->value,
                    ])
                    ->count(),
                'users' => User::query()->count(),
            ],
            'upcomingSchedules' => ShipSchedule::query()
                ->with('maritimeCourse')
                ->where('departs_at', '>=', now())
                ->orderBy('departs_at')
                ->take(5)
                ->get(),
        ]);
    }
}
