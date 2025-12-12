<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    public function store(Request $request, Patient $patient)
    {
        $this->authorize('create', Prescription::class);

        $data = $request->validate([
            'prescribed_at' => ['required', 'date'],
            'medication' => ['required', 'string', 'max:255'],
            'dosage' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:255'],
            'instructions' => ['nullable', 'string', 'max:10000'],
        ]);

        $patient->prescriptions()->create([
            ...$data,
            'doctor_id' => Auth::id(),
        ]);

        return back()->with('success', __('Prescription added successfully.'));
    }

    public function destroy(Prescription $prescription)
    {
        $this->authorize('delete', $prescription);

        $prescription->delete();

        return back()->with('success', __('Prescription deleted successfully.'));
    }
}
