<?php

namespace App\Observers;

use App\Models\Appointment;
use App\Services\AuditLogger;
use Illuminate\Support\Arr;

class AppointmentObserver
{
    public function created(Appointment $appointment): void
    {
        AuditLogger::log(
            'created',
            $appointment,
            null,
            Arr::except($appointment->getAttributes(), ['created_at', 'updated_at', 'deleted_at']),
        );
    }

    public function updated(Appointment $appointment): void
    {
        AuditLogger::log(
            'updated',
            $appointment,
            Arr::except($appointment->getOriginal(), ['created_at', 'updated_at', 'deleted_at']),
            Arr::except($appointment->getChanges(), ['created_at', 'updated_at', 'deleted_at']),
        );
    }

    public function deleted(Appointment $appointment): void
    {
        AuditLogger::log(
            'deleted',
            $appointment,
            Arr::except($appointment->getOriginal(), ['created_at', 'updated_at', 'deleted_at']),
            null,
        );
    }
}
