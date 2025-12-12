<?php

namespace App\Http\Controllers;

use App\Models\Surgery;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;

class SurgeryController extends Controller
{
    public function index(Request $request)
    {
        $query = Surgery::with(['patient', 'doctor.user']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $surgeries = $query->orderBy('scheduled_date', 'desc')->paginate(20);
        $doctors = Doctor::with('user')->get();

        return view('surgeries.index', compact('surgeries', 'doctors'));
    }

    public function create()
    {
        $patients = Patient::where('is_active', true)->get();
        $doctors = Doctor::with('user')->where('is_available', true)->get();

        return view('surgeries.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'surgery_type' => 'required|string|max:255',
            'description' => 'required|string',
            'scheduled_date' => 'required|date|after:now',
            'operating_room' => 'nullable|string|max:255',
            'anesthesia_type' => 'nullable|string',
            'notes' => 'nullable|string',
            'assistant_doctors' => 'nullable|array',
            'nursing_team' => 'nullable|array',
            'cost' => 'nullable|numeric|min:0',
        ]);

        $validated['status'] = 'scheduled';
        $surgery = Surgery::create($validated);

        return redirect()->route('surgeries.show', $surgery)
            ->with('success', __('Surgery scheduled successfully'));
    }

    public function show(Surgery $surgery)
    {
        $surgery->load(['patient', 'doctor.user', 'appointment', 'followUps.examiner.user', 'invoice']);

        return view('surgeries.show', compact('surgery'));
    }

    public function edit(Surgery $surgery)
    {
        $patients = Patient::where('is_active', true)->get();
        $doctors = Doctor::with('user')->where('is_available', true)->get();

        return view('surgeries.edit', compact('surgery', 'patients', 'doctors'));
    }

    public function update(Request $request, Surgery $surgery)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'surgery_type' => 'required|string|max:255',
            'description' => 'required|string',
            'scheduled_date' => 'required|date',
            'actual_start' => 'nullable|date',
            'actual_end' => 'nullable|date|after:actual_start',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled,postponed',
            'operating_room' => 'nullable|string|max:255',
            'anesthesia_type' => 'nullable|string',
            'complications' => 'nullable|string',
            'outcome' => 'nullable|string',
            'post_op_instructions' => 'nullable|string',
            'notes' => 'nullable|string',
            'assistant_doctors' => 'nullable|array',
            'nursing_team' => 'nullable|array',
            'cost' => 'nullable|numeric|min:0',
        ]);

        if ($validated['actual_start'] && $validated['actual_end']) {
            $start = new \DateTime($validated['actual_start']);
            $end = new \DateTime($validated['actual_end']);
            $validated['duration_minutes'] = $start->diff($end)->i + ($start->diff($end)->h * 60);
        }

        $surgery->update($validated);

        return redirect()->route('surgeries.show', $surgery)
            ->with('success', __('Surgery updated successfully'));
    }

    public function destroy(Surgery $surgery)
    {
        $surgery->delete();

        return redirect()->route('surgeries.index')
            ->with('success', __('Surgery deleted successfully'));
    }

    public function addFollowUp(Request $request, Surgery $surgery)
    {
        $validated = $request->validate([
            'follow_up_date' => 'required|date',
            'condition_assessment' => 'required|string',
            'pain_level' => 'nullable|string',
            'mobility_status' => 'nullable|string',
            'wound_condition' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'next_steps' => 'nullable|string',
            'examined_by' => 'required|exists:doctors,id',
        ]);

        $surgery->followUps()->create($validated);

        return back()->with('success', __('Follow-up added successfully'));
    }
}
