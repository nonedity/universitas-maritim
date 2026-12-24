<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('public.facilities.index', [
            'facilities' => Facility::query()
                ->orderBy('id')
                ->paginate(9),
        ]);
    }
}
