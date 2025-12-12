<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
                    ->orWhere('medical_record_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $patients = $query->latest()->paginate(15)->withQueryString();

        return view('patients.index', [
            'patients' => $patients,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(StorePatientRequest $request)
    {
        $patient = Patient::create([
            ...$request->validated(),
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('patients.show', $patient)->with('success', __('Patient created successfully.'));
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'appointments' => fn ($q) => $q->latest('scheduled_start')->limit(20),
            'surgeries' => fn ($q) => $q->latest('surgery_date')->limit(20),
            'diagnoses' => fn ($q) => $q->latest('diagnosed_at')->limit(20),
            'prescriptions' => fn ($q) => $q->latest('prescribed_at')->limit(20),
            'medicalFiles' => fn ($q) => $q->latest()->limit(20),
            'invoices' => fn ($q) => $q->latest('issue_date')->limit(10),
        ]);

        return view('patients.show', [
            'patient' => $patient,
        ]);
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', [
            'patient' => $patient,
        ]);
    }

    public function update(UpdatePatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());

        return redirect()->route('patients.show', $patient)->with('success', __('Patient updated successfully.'));
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')->with('success', __('Patient deleted successfully.'));
    }
}
