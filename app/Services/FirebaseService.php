<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class FirebaseService
{
    public function send(string $deviceId, string $text): void
    {
        Log::info('Mock send to Firebase', [
            'deviceId' => $deviceId,
            'text'     => $text
        ]);
    }
}