<?php

namespace App\Services;

use App\DTO\FcmMessage;
use App\Repositories\FcmJobRepository;
use App\Contracts\Fcm\FcmNotificationHandlerInterface;
use App\Services\FirebaseService;
use App\Services\RabbitMqPublisher;


class FcmNotificationService implements FcmNotificationHandlerInterface
{
    public function __construct(
        private FirebaseService $firebaseService,
        private FcmJobRepository $repository,
        private RabbitMqPublisher $publisher
    ) {}

    public function process(FcmMessage $message): void
    {
        $this->firebaseService->send(
            $message->deviceId,
            $message->text
        );

        $deliverAt = now();

        $this->repository->save(
            $message->identifier,
            $deliverAt
        );

        $this->publisher->publish([
            'identifier' => $message->identifier,
            'delivered_at'  => $deliverAt
        ]);
    }
}
