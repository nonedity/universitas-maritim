<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        return view('public.study-programs.index', [
            'studyPrograms' => StudyProgram::query()
                ->orderBy('id')
                ->paginate(6),
        ]);
    }
}
