<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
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
        return $user->hasAnyRole(['Receptionist', 'Doctor']);
    }

    public function view(User $user, Invoice $invoice): bool
    {
        if ($user->hasAnyRole(['Receptionist', 'Doctor'])) {
            return true;
        }

        return $user->hasRole('Patient') && $invoice->patient?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Receptionist');
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $user->hasRole('Receptionist');
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return false;
    }
}
