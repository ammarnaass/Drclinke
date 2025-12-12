<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('Admin') ?? false;
    }

    public function rules(): array
    {
        $userId = $this->route('staff') instanceof \App\Models\User ? $this->route('staff')->id : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],

            'role' => ['required', Rule::in(['Admin', 'Doctor', 'Nurse', 'Receptionist', 'Technician', 'Patient'])],

            'staff_profile.staff_type' => ['required', Rule::in(['admin', 'doctor', 'nurse', 'receptionist', 'technician'])],
            'staff_profile.phone' => ['nullable', 'string', 'max:50'],
            'staff_profile.specialization' => ['nullable', 'string', 'max:255'],
            'staff_profile.biography' => ['nullable', 'string', 'max:10000'],
            'staff_profile.working_hours' => ['nullable', 'array'],
            'staff_profile.active' => ['nullable', 'boolean'],
        ];
    }
}
