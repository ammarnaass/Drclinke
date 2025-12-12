<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SmsSender
{
    public function send(?string $to, string $message): void
    {
        if (! $to) {
            return;
        }

        Log::info('SMS notification', [
            'to' => $to,
            'message' => $message,
        ]);
    }
}
