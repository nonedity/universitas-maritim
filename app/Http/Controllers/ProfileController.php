<?php

namespace App\Http\Controllers;

use App\Support\SampleData;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('public.profile', [
            'welcome' => SampleData::welcomePage(),
            'visionMission' => SampleData::visionMissionPage(),
            'programCount' => count(SampleData::studyPrograms()),
            'facilityCount' => count(SampleData::facilities()),
        ]);
    }
}
