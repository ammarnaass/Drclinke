<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorApiController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('user')->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => $doctors,
        ]);
    }

    public function show(Doctor $doctor)
    {
        return response()->json([
            'success' => true,
            'data' => $doctor->load(['user', 'appointments', 'surgeries']),
        ]);
    }

    public function available()
    {
        $doctors = Doctor::with('user')
            ->where('is_available', true)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $doctors,
        ]);
    }

    public function schedule(Doctor $doctor)
    {
        $appointments = $doctor->appointments()
            ->upcoming()
            ->with('patient')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'doctor' => $doctor->load('user'),
                'appointments' => $appointments,
            ],
        ]);
    }
}
