<?php

namespace App\Http\Controllers;

use App\Models\Specialist;
use App\Models\SalonInfo;
use Illuminate\View\View;

class SpecialistController extends Controller
{
    public function index(): View
    {
        $specialists = Specialist::all();
        $salonInfo = SalonInfo::first();
        return view('specialists-list', compact('specialists', 'salonInfo'));
    }
}