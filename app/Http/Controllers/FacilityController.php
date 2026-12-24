<?php

namespace App\Http\Controllers;

use App\Support\SampleData;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('public.facilities.index', [
            'facilities' => collect(SampleData::facilities()),
        ]);
    }
}
