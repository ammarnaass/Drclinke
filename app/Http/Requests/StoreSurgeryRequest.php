<?php

namespace App\Http\Requests;

use App\Models\Surgery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSurgeryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Surgery::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'surgery_type' => ['required', 'string', 'max:255'],
            'surgery_date' => ['required', 'date'],
            'results' => ['nullable', 'string', 'max:10000'],
            'recovery_status' => ['nullable', Rule::in(['planned', 'in_progress', 'recovering', 'recovered', 'complications'])],
            'report_text' => ['nullable', 'string', 'max:50000'],
        ];
    }
}
