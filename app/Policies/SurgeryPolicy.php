<?php

namespace App\Policies;

use App\Models\Surgery;
use App\Models\User;

class SurgeryPolicy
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

    public function view(User $user, Surgery $surgery): bool
    {
        if ($user->hasAnyRole(['Doctor', 'Nurse', 'Receptionist'])) {
            return true;
        }

        return $user->hasRole('Patient') && $surgery->patient?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Doctor');
    }

    public function update(User $user, Surgery $surgery): bool
    {
        return $user->hasRole('Doctor') && $surgery->doctor_id === $user->id;
    }

    public function delete(User $user, Surgery $surgery): bool
    {
        return false;
    }
}
