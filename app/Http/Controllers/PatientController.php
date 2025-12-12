<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('medical_number', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->has('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $patients = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
            'chronic_diseases' => 'nullable|string',
            'current_medications' => 'nullable|string',
            'insurance_company' => 'nullable|string|max:255',
            'insurance_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('patients', 'public');
        }

        $patient = Patient::create($validated);

        return redirect()->route('patients.show', $patient)
            ->with('success', __('Patient created successfully'));
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'appointments.doctor.user',
            'surgeries.doctor.user',
            'medicalRecords.doctor.user',
            'medicalFiles',
            'invoices',
            'prescriptions.doctor.user'
        ]);

        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
            'chronic_diseases' => 'nullable|string',
            'current_medications' => 'nullable|string',
            'insurance_company' => 'nullable|string|max:255',
            'insurance_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($patient->avatar) {
                Storage::disk('public')->delete($patient->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('patients', 'public');
        }

        $patient->update($validated);

        return redirect()->route('patients.show', $patient)
            ->with('success', __('Patient updated successfully'));
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', __('Patient deleted successfully'));
    }

    public function uploadFile(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'file' => 'required|file|max:10240',
            'file_type' => 'required|in:xray,ct,mri,document,report',
            'description' => 'nullable|string',
            'file_date' => 'nullable|date',
        ]);

        $file = $request->file('file');
        $path = $file->store('medical-files/' . $patient->id, 'public');

        $patient->medicalFiles()->create([
            'uploaded_by' => auth()->id(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $validated['file_type'],
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'description' => $validated['description'] ?? null,
            'file_date' => $validated['file_date'] ?? now(),
        ]);

        return back()->with('success', __('File uploaded successfully'));
    }
}
