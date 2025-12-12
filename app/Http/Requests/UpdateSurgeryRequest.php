<?php

namespace App\Http\Requests;

use App\Models\Surgery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSurgeryRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Surgery $surgery */
        $surgery = $this->route('surgery');

        return $this->user()?->can('update', $surgery) ?? false;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'surgery_type' => ['required', 'string', 'max:255'],
            'surgery_date' => ['required', 'date'],
            'results' => ['nullable', 'string', 'max:10000'],
            'recovery_status' => ['required', Rule::in(['planned', 'in_progress', 'recovering', 'recovered', 'complications'])],
            'report_text' => ['nullable', 'string', 'max:50000'],
        ];
    }
}
