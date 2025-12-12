<?php

namespace App\Policies;

use App\Models\MedicalFile;
use App\Models\User;

class MedicalFilePolicy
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
        return $user->hasAnyRole(['Doctor', 'Nurse', 'Receptionist', 'Patient']);
    }

    public function view(User $user, MedicalFile $medicalFile): bool
    {
        if ($user->hasAnyRole(['Doctor', 'Nurse', 'Receptionist'])) {
            if ($medicalFile->visibility === 'doctor') {
                return $user->hasRole('Doctor');
            }

            return true;
        }

        if ($user->hasRole('Patient') && $medicalFile->patient?->user_id === $user->id) {
            return $medicalFile->visibility === 'patient';
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Doctor', 'Nurse', 'Receptionist', 'Patient']);
    }

    public function delete(User $user, MedicalFile $medicalFile): bool
    {
        if ($user->hasAnyRole(['Doctor', 'Nurse', 'Receptionist'])) {
            return true;
        }

        return $user->hasRole('Patient')
            && $medicalFile->patient?->user_id === $user->id
            && $medicalFile->visibility === 'patient';
    }
}
