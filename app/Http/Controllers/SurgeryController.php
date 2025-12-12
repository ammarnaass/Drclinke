<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSurgeryRequest;
use App\Http\Requests\UpdateSurgeryRequest;
use App\Models\Patient;
use App\Models\Surgery;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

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

        $surgeries = $query->paginate(20)->withQueryString();

        return view('surgeries.index', [
            'surgeries' => $surgeries,
        ]);
    }

    public function create()
    {
        $patients = Patient::query()->orderBy('full_name')->limit(1000)->get();
        $doctors = User::query()->role('Doctor')->orderBy('name')->get();

        return view('surgeries.create', [
            'patients' => $patients,
            'doctors' => $doctors,
        ]);
    }

    public function store(StoreSurgeryRequest $request)
    {
        $surgery = Surgery::create([
            ...$request->validated(),
            'recovery_status' => $request->validated('recovery_status') ?? 'planned',
        ]);

        return redirect()->route('surgeries.show', $surgery)->with('success', __('Surgery created successfully.'));
    }

    public function show(Surgery $surgery)
    {
        $surgery->load(['patient', 'doctor', 'medicalFiles']);

        return view('surgeries.show', [
            'surgery' => $surgery,
        ]);
    }

    public function edit(Surgery $surgery)
    {
        $patients = Patient::query()->orderBy('full_name')->limit(1000)->get();
        $doctors = User::query()->role('Doctor')->orderBy('name')->get();

        return view('surgeries.edit', [
            'surgery' => $surgery,
            'patients' => $patients,
            'doctors' => $doctors,
        ]);
    }

    public function update(UpdateSurgeryRequest $request, Surgery $surgery)
    {
        $surgery->update($request->validated());

        return redirect()->route('surgeries.show', $surgery)->with('success', __('Surgery updated successfully.'));
    }

    public function destroy(Surgery $surgery)
    {
        $surgery->delete();

        return redirect()->route('surgeries.index')->with('success', __('Surgery deleted successfully.'));
    }

    public function exportPdf(Surgery $surgery)
    {
        $this->authorize('view', $surgery);

        $surgery->load(['patient', 'doctor']);

        $pdf = Pdf::loadView('surgeries.report', [
            'surgery' => $surgery,
        ]);

        return $pdf->download('surgery-report-'.$surgery->id.'.pdf');
    }
}
