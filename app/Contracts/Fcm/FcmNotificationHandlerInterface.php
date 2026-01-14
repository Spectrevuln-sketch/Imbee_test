<?php

namespace App\Contracts\Fcm;

use App\DTO\FcmMessage;
interface FcmNotificationHandlerInterface
{
    public function process(FcmMessage $message): void;
}
