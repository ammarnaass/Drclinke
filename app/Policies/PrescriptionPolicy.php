<?php

namespace App\Policies;

use App\Models\Prescription;
use App\Models\User;

class PrescriptionPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole('Admin')) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Doctor', 'Nurse', 'Receptionist']);
    }

    public function view(User $user, Prescription $prescription): bool
    {
        if ($user->hasAnyRole(['Doctor', 'Nurse', 'Receptionist'])) {
            return true;
        }

        return $user->hasRole('Patient') && $prescription->patient?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Doctor');
    }

    public function delete(User $user, Prescription $prescription): bool
    {
        return $user->hasRole('Doctor') && $prescription->doctor_id === $user->id;
    }
}
