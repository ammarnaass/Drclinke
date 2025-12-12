<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiagnosisController extends Controller
{
    public function store(Request $request, Patient $patient)
    {
        $this->authorize('create', Diagnosis::class);

        $data = $request->validate([
            'condition' => ['required', 'string', 'max:255'],
            'diagnosed_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $patient->diagnoses()->create([
            ...$data,
            'doctor_id' => Auth::id(),
        ]);

        return back()->with('success', __('Diagnosis added successfully.'));
    }

    public function destroy(Diagnosis $diagnosis)
    {
        $this->authorize('delete', $diagnosis);

        $diagnosis->delete();

        return back()->with('success', __('Diagnosis deleted successfully.'));
    }
}
