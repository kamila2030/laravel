<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Specialist;
use App\Models\Appointment;
use App\Models\SalonInfo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function showSpecialists($serviceId = null): View
    {
        $salonInfo = SalonInfo::first();
        $services = Service::all();
        $selectedService = null;
        $specialists = collect();
        
        if ($serviceId) {
            $selectedService = Service::with('specialists')->findOrFail($serviceId);
            $specialists = $selectedService->specialists;
        }
        
        return view('appointment', compact('services', 'selectedService', 'specialists', 'salonInfo'));
    }
    
    public function getSpecialistsByService($serviceId): JsonResponse
    {
        $service = Service::with('specialists')->findOrFail($serviceId);
        $specialists = $service->specialists;
        
        return response()->json([
            'specialists' => $specialists->map(function($specialist) {
                return [
                    'id' => $specialist->id,
                    'name' => $specialist->name,
                    'specialization' => $specialist->specialization,
                    'photo_url' => $specialist->photo_url,
                    'experience_years' => $specialist->experience_years
                ];
            })
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'service_id' => 'required|exists:services,id',
                'specialist_id' => 'required|exists:specialists,id',
                'client_name' => 'required|min:2|max:100',
                'client_phone' => 'required|min:10|max:20',
                'appointment_time' => 'required|date|after:now'
            ]);

            Appointment::create($validated);
            
            return response()->json(['success' => true, 'message' => 'Вы успешно записаны!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}