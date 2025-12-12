<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicalFileRequest;
use App\Models\Appointment;
use App\Models\Diagnosis;
use App\Models\MedicalFile;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Surgery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MedicalFileController extends Controller
{
    public function index(Patient $patient)
    {
        $this->authorize('view', $patient);

        $files = $patient->medicalFiles()->latest()->paginate(20);

        return view('medical_files.index', [
            'patient' => $patient,
            'files' => $files,
        ]);
    }

    public function store(StoreMedicalFileRequest $request, Patient $patient)
    {
        $this->authorize('view', $patient);

        $data = $request->validated();

        $uploaded = $request->file('file');
        $path = $uploaded->store('medical-files/'.$patient->id, 'public');

        $fileableType = null;
        $fileableId = null;

        if (! empty($data['fileable_type']) && ! empty($data['fileable_id'])) {
            $allowed = [
                Appointment::class,
                Surgery::class,
                Diagnosis::class,
                Prescription::class,
            ];

            if (in_array($data['fileable_type'], $allowed, true)) {
                $model = $data['fileable_type']::find($data['fileable_id']);

                if ($model && (int) $model->patient_id === (int) $patient->id) {
                    $fileableType = $data['fileable_type'];
                    $fileableId = (int) $data['fileable_id'];
                }
            }
        }

        $medicalFile = $patient->medicalFiles()->create([
            'fileable_type' => $fileableType,
            'fileable_id' => $fileableId,
            'category' => $data['category'],
            'visibility' => $data['visibility'],
            'description' => $data['description'] ?? null,
            'disk' => 'public',
            'path' => $path,
            'original_name' => $uploaded->getClientOriginalName(),
            'mime_type' => $uploaded->getClientMimeType() ?? $uploaded->getMimeType(),
            'size' => $uploaded->getSize() ?: 0,
            'uploaded_by' => Auth::id(),
        ]);

        return redirect()->route('patients.files.index', $patient)->with('success', __('File uploaded successfully.'));
    }

    public function download(MedicalFile $medicalFile)
    {
        $this->authorize('view', $medicalFile);

        return Storage::disk($medicalFile->disk)->download($medicalFile->path, $medicalFile->original_name);
    }

    public function destroy(MedicalFile $medicalFile)
    {
        $this->authorize('delete', $medicalFile);

        Storage::disk($medicalFile->disk)->delete($medicalFile->path);
        $medicalFile->delete();

        return back()->with('success', __('File deleted successfully.'));
    }
}
