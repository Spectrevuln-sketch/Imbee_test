<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DTO\FcmMessage;
use App\Services\FcmNotificationService;

class FcmNotificationController extends Controller
{
     public function handle(array $payload): void
    {
        $message = FcmMessage::fromArray($payload);

        app(FcmNotificationService::class)->process($message);
    }
}
