<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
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

    public function view(User $user, Appointment $appointment): bool
    {
        if ($user->hasAnyRole(['Doctor', 'Nurse', 'Receptionist'])) {
            return true;
        }

        return $user->hasRole('Patient') && $appointment->patient?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Receptionist');
    }

    public function update(User $user, Appointment $appointment): bool
    {
        if ($user->hasRole('Receptionist')) {
            return true;
        }

        if ($user->hasRole('Doctor')) {
            return $appointment->doctor_id === $user->id;
        }

        return false;
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return $user->hasRole('Receptionist');
    }
}
