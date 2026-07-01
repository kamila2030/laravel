<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\SalonInfo;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function home(): View
    {
        $salonInfo = SalonInfo::first();
        return view('home', compact('salonInfo'));
    }
    
    public function index(): View
    {
        $services = Service::all();
        $salonInfo = SalonInfo::first();
        return view('services', compact('services', 'salonInfo'));
    }
}