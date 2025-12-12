<?php

namespace App\Observers;

use App\Models\Surgery;
use App\Services\AuditLogger;
use Illuminate\Support\Arr;

class SurgeryObserver
{
    public function created(Surgery $surgery): void
    {
        AuditLogger::log(
            'created',
            $surgery,
            null,
            Arr::except($surgery->getAttributes(), ['created_at', 'updated_at', 'deleted_at']),
        );
    }

    public function updated(Surgery $surgery): void
    {
        AuditLogger::log(
            'updated',
            $surgery,
            Arr::except($surgery->getOriginal(), ['created_at', 'updated_at', 'deleted_at']),
            Arr::except($surgery->getChanges(), ['created_at', 'updated_at', 'deleted_at']),
        );
    }

    public function deleted(Surgery $surgery): void
    {
        AuditLogger::log(
            'deleted',
            $surgery,
            Arr::except($surgery->getOriginal(), ['created_at', 'updated_at', 'deleted_at']),
            null,
        );
    }
}
