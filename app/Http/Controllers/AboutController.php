<?php

namespace App\Http\Controllers;

use App\Models\SalonInfo;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $salonInfo = SalonInfo::first();
        return view('about', compact('salonInfo'));
    }
}