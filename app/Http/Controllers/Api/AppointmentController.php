<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Appointment::class, 'appointment');
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Appointment::query()->with(['patient', 'doctor'])->latest('scheduled_start');

        if ($user->hasRole('Doctor')) {
            $query->where('doctor_id', $user->id);
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        return $query->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'scheduled_start' => ['required', 'date'],
            'scheduled_end' => ['required', 'date', 'after:scheduled_start'],
            'status' => ['nullable', Rule::in(['scheduled', 'completed', 'cancelled', 'no_show'])],
            'reason' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $doctor = User::findOrFail($data['doctor_id']);

        if (! $doctor->hasRole('Doctor')) {
            return response()->json(['message' => 'Selected user is not a doctor.'], 422);
        }

        $start = Carbon::parse($data['scheduled_start']);
        $end = Carbon::parse($data['scheduled_end']);

        $overlap = Appointment::query()
            ->where('doctor_id', $doctor->id)
            ->where('status', 'scheduled')
            ->where('scheduled_start', '<', $end)
            ->where('scheduled_end', '>', $start)
            ->exists();

        if ($overlap) {
            return response()->json(['message' => 'Doctor is not available in this time range.'], 422);
        }

        $appointment = Appointment::create([
            ...$data,
            'status' => $data['status'] ?? 'scheduled',
            'created_by' => Auth::id(),
        ]);

        return response()->json($appointment->load(['patient', 'doctor']), 201);
    }

    public function show(Appointment $appointment)
    {
        return $appointment->load(['patient', 'doctor']);
    }

    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'scheduled_start' => ['required', 'date'],
            'scheduled_end' => ['required', 'date', 'after:scheduled_start'],
            'status' => ['required', Rule::in(['scheduled', 'completed', 'cancelled', 'no_show'])],
            'reason' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        if ($data['status'] === 'cancelled') {
            $data['cancelled_at'] = $appointment->cancelled_at ?? now();
        }

        $appointment->update($data);

        return $appointment->load(['patient', 'doctor']);
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
