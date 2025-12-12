<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

class PatientPolicy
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

    public function view(User $user, Patient $patient): bool
    {
        if ($user->hasAnyRole(['Doctor', 'Nurse', 'Receptionist'])) {
            return true;
        }

        return $user->hasRole('Patient') && $patient->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Receptionist');
    }

    public function update(User $user, Patient $patient): bool
    {
        if ($user->hasAnyRole(['Receptionist', 'Doctor'])) {
            return true;
        }

        return $user->hasRole('Patient') && $patient->user_id === $user->id;
    }

    public function delete(User $user, Patient $patient): bool
    {
        return false;
    }
}
