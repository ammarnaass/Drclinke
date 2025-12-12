<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentApiController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor.user'])->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => $appointments,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after:now',
            'type' => 'required|in:consultation,follow_up,surgery,emergency',
        ]);

        $appointment = Appointment::create($validated);

        return response()->json([
            'success' => true,
            'data' => $appointment->load(['patient', 'doctor.user']),
            'message' => 'Appointment created successfully',
        ], 201);
    }

    public function show(Appointment $appointment)
    {
        return response()->json([
            'success' => true,
            'data' => $appointment->load(['patient', 'doctor.user']),
        ]);
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        $appointment->update([
            'status' => 'cancelled',
            'cancelled_by' => auth()->user()->name,
            'cancellation_reason' => $request->input('reason'),
            'cancelled_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Appointment cancelled successfully',
        ]);
    }

    public function availableSlots(Request $request, Doctor $doctor)
    {
        $date = new \DateTime($request->input('date'));
        $slots = $doctor->getAvailableTimeSlots($date);

        return response()->json([
            'success' => true,
            'data' => $slots,
        ]);
    }
}
