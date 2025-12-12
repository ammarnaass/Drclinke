<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor.user']);

        if ($request->has('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        if ($request->has('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('view') && $request->view === 'calendar') {
            $appointments = $query->get();
            $doctors = Doctor::with('user')->where('is_available', true)->get();
            return view('appointments.calendar', compact('appointments', 'doctors'));
        }

        $appointments = $query->orderBy('appointment_date', 'desc')->paginate(20);
        $doctors = Doctor::with('user')->where('is_available', true)->get();

        return view('appointments.index', compact('appointments', 'doctors'));
    }

    public function create(Request $request)
    {
        $patients = Patient::where('is_active', true)->get();
        $doctors = Doctor::with('user')->where('is_available', true)->get();
        
        $selectedPatient = $request->has('patient_id') 
            ? Patient::find($request->patient_id) 
            : null;

        return view('appointments.create', compact('patients', 'doctors', 'selectedPatient'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after:now',
            'duration' => 'required|integer|min:15|max:180',
            'type' => 'required|in:consultation,follow_up,surgery,emergency',
            'reason' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $doctor = Doctor::find($validated['doctor_id']);
        $appointmentDate = new \DateTime($validated['appointment_date']);
        
        $existingAppointment = Appointment::where('doctor_id', $validated['doctor_id'])
            ->where('appointment_date', $validated['appointment_date'])
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->first();

        if ($existingAppointment) {
            return back()->withErrors(['appointment_date' => __('This time slot is already booked')])
                ->withInput();
        }

        $validated['status'] = 'scheduled';
        $appointment = Appointment::create($validated);

        return redirect()->route('appointments.show', $appointment)
            ->with('success', __('Appointment created successfully'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor.user', 'invoice']);

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        if (!$appointment->canBeRescheduled()) {
            return back()->with('error', __('This appointment cannot be edited'));
        }

        $patients = Patient::where('is_active', true)->get();
        $doctors = Doctor::with('user')->where('is_available', true)->get();

        return view('appointments.edit', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        if (!$appointment->canBeRescheduled()) {
            return back()->with('error', __('This appointment cannot be edited'));
        }

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after:now',
            'duration' => 'required|integer|min:15|max:180',
            'type' => 'required|in:consultation,follow_up,surgery,emergency',
            'status' => 'required|in:scheduled,confirmed,completed,cancelled,no_show',
            'reason' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'prescription' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($validated['appointment_date'] != $appointment->appointment_date || 
            $validated['doctor_id'] != $appointment->doctor_id) {
            $existingAppointment = Appointment::where('doctor_id', $validated['doctor_id'])
                ->where('appointment_date', $validated['appointment_date'])
                ->where('id', '!=', $appointment->id)
                ->whereIn('status', ['scheduled', 'confirmed'])
                ->first();

            if ($existingAppointment) {
                return back()->withErrors(['appointment_date' => __('This time slot is already booked')])
                    ->withInput();
            }
        }

        $appointment->update($validated);

        return redirect()->route('appointments.show', $appointment)
            ->with('success', __('Appointment updated successfully'));
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', __('Appointment deleted successfully'));
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        if (!$appointment->canBeCancelled()) {
            return back()->with('error', __('This appointment cannot be cancelled'));
        }

        $validated = $request->validate([
            'cancellation_reason' => 'required|string',
        ]);

        $appointment->update([
            'status' => 'cancelled',
            'cancelled_by' => auth()->user()->name,
            'cancellation_reason' => $validated['cancellation_reason'],
            'cancelled_at' => now(),
        ]);

        return back()->with('success', __('Appointment cancelled successfully'));
    }

    public function getAvailableSlots(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date',
        ]);

        $doctor = Doctor::find($validated['doctor_id']);
        $date = new \DateTime($validated['date']);
        
        $slots = $doctor->getAvailableTimeSlots($date);

        return response()->json(['slots' => $slots]);
    }
}
