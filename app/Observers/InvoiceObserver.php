<?php

namespace App\Observers;

use App\Models\Invoice;
use App\Services\AuditLogger;
use Illuminate\Support\Arr;

class InvoiceObserver
{
    public function created(Invoice $invoice): void
    {
        AuditLogger::log(
            'created',
            $invoice,
            null,
            Arr::except($invoice->getAttributes(), ['created_at', 'updated_at', 'deleted_at']),
        );
    }

    public function updated(Invoice $invoice): void
    {
        AuditLogger::log(
            'updated',
            $invoice,
            Arr::except($invoice->getOriginal(), ['created_at', 'updated_at', 'deleted_at']),
            Arr::except($invoice->getChanges(), ['created_at', 'updated_at', 'deleted_at']),
        );
    }

    public function deleted(Invoice $invoice): void
    {
        AuditLogger::log(
            'deleted',
            $invoice,
            Arr::except($invoice->getOriginal(), ['created_at', 'updated_at', 'deleted_at']),
            null,
        );
    }
}
