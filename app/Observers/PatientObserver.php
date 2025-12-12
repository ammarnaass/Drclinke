<?php

namespace App\Observers;

use App\Models\Patient;
use App\Services\AuditLogger;
use Illuminate\Support\Arr;

class PatientObserver
{
    public function created(Patient $patient): void
    {
        AuditLogger::log(
            'created',
            $patient,
            null,
            Arr::except($patient->getAttributes(), ['created_at', 'updated_at', 'deleted_at']),
        );
    }

    public function updated(Patient $patient): void
    {
        AuditLogger::log(
            'updated',
            $patient,
            Arr::except($patient->getOriginal(), ['created_at', 'updated_at', 'deleted_at']),
            Arr::except($patient->getChanges(), ['created_at', 'updated_at', 'deleted_at']),
        );
    }

    public function deleted(Patient $patient): void
    {
        AuditLogger::log(
            'deleted',
            $patient,
            Arr::except($patient->getOriginal(), ['created_at', 'updated_at', 'deleted_at']),
            null,
        );
    }
}
