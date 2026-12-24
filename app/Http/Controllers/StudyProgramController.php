<?php

namespace App\Http\Controllers;

use App\Support\SampleData;
use Illuminate\Contracts\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        return view('public.study-programs.index', [
            'studyPrograms' => collect(SampleData::studyPrograms()),
        ]);
    }
}
