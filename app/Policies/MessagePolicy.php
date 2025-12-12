<?php

namespace App\Policies;

use App\Models\Message;
use App\Models\User;

class MessagePolicy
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

    public function view(User $user, Message $message): bool
    {
        return $message->sender_id === $user->id || $message->recipient_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user !== null;
    }
}
