<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Surgery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SurgeryController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Surgery::class, 'surgery');
    }

    public function index(Request $request)
    {
        $query = Surgery::query()->with(['patient', 'doctor'])->latest('surgery_date');

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->integer('patient_id'));
        }

        return $query->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'surgery_type' => ['required', 'string', 'max:255'],
            'surgery_date' => ['required', 'date'],
            'results' => ['nullable', 'string', 'max:10000'],
            'recovery_status' => ['nullable', Rule::in(['planned', 'in_progress', 'recovering', 'recovered', 'complications'])],
            'report_text' => ['nullable', 'string', 'max:50000'],
        ]);

        $surgery = Surgery::create([
            ...$data,
            'recovery_status' => $data['recovery_status'] ?? 'planned',
        ]);

        return response()->json($surgery->load(['patient', 'doctor']), 201);
    }

    public function show(Surgery $surgery)
    {
        return $surgery->load(['patient', 'doctor', 'medicalFiles']);
    }

    public function update(Request $request, Surgery $surgery)
    {
        $data = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'surgery_type' => ['required', 'string', 'max:255'],
            'surgery_date' => ['required', 'date'],
            'results' => ['nullable', 'string', 'max:10000'],
            'recovery_status' => ['required', Rule::in(['planned', 'in_progress', 'recovering', 'recovered', 'complications'])],
            'report_text' => ['nullable', 'string', 'max:50000'],
        ]);

        $surgery->update($data);

        return $surgery->load(['patient', 'doctor']);
    }

    public function destroy(Surgery $surgery)
    {
        $surgery->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
