<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientApiController extends Controller
{
    public function index()
    {
        $patients = Patient::with(['appointments', 'surgeries'])->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => $patients,
        ]);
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
        ]);

        $patient = Patient::create($validated);

        return response()->json([
            'success' => true,
            'data' => $patient,
            'message' => 'Patient created successfully',
        ], 201);
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'appointments.doctor.user',
            'surgeries.doctor.user',
            'medicalRecords',
            'medicalFiles',
            'invoices'
        ]);

        return response()->json([
            'success' => true,
            'data' => $patient,
        ]);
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
        ]);

        $patient->update($validated);

        return response()->json([
            'success' => true,
            'data' => $patient,
            'message' => 'Patient updated successfully',
        ]);
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Patient deleted successfully',
        ]);
    }

    public function medicalHistory(Patient $patient)
    {
        $history = [
            'appointments' => $patient->appointments()->with('doctor.user')->get(),
            'surgeries' => $patient->surgeries()->with('doctor.user')->get(),
            'medical_records' => $patient->medicalRecords()->with('doctor.user')->get(),
            'prescriptions' => $patient->prescriptions()->with('doctor.user')->get(),
            'medical_files' => $patient->medicalFiles()->get(),
        ];

        return response()->json([
            'success' => true,
            'data' => $history,
        ]);
    }

    public function uploadFile(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'file' => 'required|file|max:10240',
            'file_type' => 'required|in:xray,ct,mri,document,report',
            'description' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $path = $file->store('medical-files/' . $patient->id, 'public');

        $medicalFile = $patient->medicalFiles()->create([
            'uploaded_by' => auth()->id(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $validated['file_type'],
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'description' => $validated['description'] ?? null,
            'file_date' => now(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $medicalFile,
            'message' => 'File uploaded successfully',
        ], 201);
    }
}
