<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostType;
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
                    ->ofType(PostType::News)
                    ->published()
                    ->count(),
                'courses' => MaritimeCourse::query()
                    ->published()
                    ->count(),
                'schedules' => ShipSchedule::query()
                    ->active()
                    ->count(),
                'users' => User::query()->count(),
            ],
            'upcomingSchedules' => ShipSchedule::query()
                ->with('maritimeCourse')
                ->upcoming()
                ->orderBy('departs_at')
                ->take(5)
                ->get(),
        ]);
    }
}
