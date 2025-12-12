<?php

namespace App\Http\Requests;

use App\Models\MedicalFile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMedicalFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', MedicalFile::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:20480'],
            'category' => ['required', Rule::in(['xray', 'ct', 'mri', 'prescription', 'surgery', 'diagnosis', 'other'])],
            'visibility' => ['required', Rule::in(['doctor', 'staff', 'patient'])],
            'description' => ['nullable', 'string', 'max:255'],
            'fileable_type' => ['nullable', 'string', 'max:255'],
            'fileable_id' => ['nullable', 'integer'],
        ];
    }
}
