<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Patient::class, 'patient');
    }

    public function index(Request $request)
    {
        $query = Patient::query();

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('medical_record_number', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'medical_record_number' => ['required', 'string', 'max:50', 'unique:patients,medical_record_number'],
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $patient = Patient::create([
            ...$data,
            'created_by' => Auth::id(),
        ]);

        return response()->json($patient, 201);
    }

    public function show(Patient $patient)
    {
        $patient->load(['appointments', 'surgeries', 'diagnoses', 'prescriptions', 'medicalFiles', 'invoices']);

        return $patient;
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'medical_record_number' => ['required', 'string', 'max:50', Rule::unique('patients', 'medical_record_number')->ignore($patient->id)],
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $patient->update($data);

        return $patient;
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
