<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('user')->orderBy('created_at', 'desc')->paginate(20);

        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'specialization' => 'required|string|max:255',
            'license_number' => 'required|string|unique:doctors,license_number',
            'biography' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'experience_years' => 'required|integer|min:0',
            'consultation_fee' => 'required|numeric|min:0',
            'work_start_time' => 'required|date_format:H:i',
            'work_end_time' => 'required|date_format:H:i|after:work_start_time',
            'working_days' => 'required|array|min:1',
            'working_days.*' => 'in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',
            'appointment_duration' => 'required|integer|min:15|max:120',
        ]);

        $doctorRole = Role::where('name', 'doctor')->first();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'role_id' => $doctorRole?->id,
            'is_active' => true,
        ]);

        $doctor = $user->doctor()->create([
            'specialization' => $validated['specialization'],
            'license_number' => $validated['license_number'],
            'biography' => $validated['biography'] ?? null,
            'qualifications' => $validated['qualifications'] ?? null,
            'experience_years' => $validated['experience_years'],
            'consultation_fee' => $validated['consultation_fee'],
            'work_start_time' => $validated['work_start_time'],
            'work_end_time' => $validated['work_end_time'],
            'working_days' => $validated['working_days'],
            'appointment_duration' => $validated['appointment_duration'],
            'is_available' => true,
        ]);

        return redirect()->route('doctors.show', $doctor)
            ->with('success', __('Doctor created successfully'));
    }

    public function show(Doctor $doctor)
    {
        $doctor->load([
            'user',
            'appointments.patient',
            'surgeries.patient'
        ]);

        $upcomingAppointments = $doctor->appointments()
            ->upcoming()
            ->with('patient')
            ->orderBy('appointment_date')
            ->limit(10)
            ->get();

        $stats = [
            'total_appointments' => $doctor->appointments()->count(),
            'completed_appointments' => $doctor->appointments()->where('status', 'completed')->count(),
            'total_surgeries' => $doctor->surgeries()->count(),
            'completed_surgeries' => $doctor->surgeries()->where('status', 'completed')->count(),
        ];

        return view('doctors.show', compact('doctor', 'upcomingAppointments', 'stats'));
    }

    public function edit(Doctor $doctor)
    {
        $doctor->load('user');

        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $doctor->user_id,
            'phone' => 'nullable|string|max:20',
            'specialization' => 'required|string|max:255',
            'license_number' => 'required|string|unique:doctors,license_number,' . $doctor->id,
            'biography' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'experience_years' => 'required|integer|min:0',
            'consultation_fee' => 'required|numeric|min:0',
            'work_start_time' => 'required|date_format:H:i',
            'work_end_time' => 'required|date_format:H:i|after:work_start_time',
            'working_days' => 'required|array|min:1',
            'working_days.*' => 'in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',
            'appointment_duration' => 'required|integer|min:15|max:120',
            'is_available' => 'boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $doctor->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);

        if (!empty($validated['password'])) {
            $doctor->user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        $doctor->update([
            'specialization' => $validated['specialization'],
            'license_number' => $validated['license_number'],
            'biography' => $validated['biography'] ?? null,
            'qualifications' => $validated['qualifications'] ?? null,
            'experience_years' => $validated['experience_years'],
            'consultation_fee' => $validated['consultation_fee'],
            'work_start_time' => $validated['work_start_time'],
            'work_end_time' => $validated['work_end_time'],
            'working_days' => $validated['working_days'],
            'appointment_duration' => $validated['appointment_duration'],
            'is_available' => $validated['is_available'] ?? $doctor->is_available,
        ]);

        return redirect()->route('doctors.show', $doctor)
            ->with('success', __('Doctor updated successfully'));
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->user->delete();

        return redirect()->route('doctors.index')
            ->with('success', __('Doctor deleted successfully'));
    }
}
