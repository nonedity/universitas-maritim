<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Page;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('public.profile', [
            'welcome' => Page::query()->where('key', 'welcome')->firstOrFail(),
            'visionMission' => Page::query()->where('key', 'vision_mission')->firstOrFail(),
            'programCount' => StudyProgram::query()->count(),
            'facilityCount' => Facility::query()->count(),
        ]);
    }
}
