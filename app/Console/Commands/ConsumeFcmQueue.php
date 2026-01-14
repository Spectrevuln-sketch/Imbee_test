<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use App\Contracts\Fcm\FcmNotificationHandlerInterface;
use App\DTO\FcmMessage;

class ConsumeFcmQueue extends Command
{
    protected $signature = 'fcm:consume';
    protected $description = 'Consume FCM notification queue';

    public function handle()
    {
        $conn = new AMQPStreamConnection(
            config('queue.connections.rabbitmq.host'),
            config('queue.connections.rabbitmq.port'),
            config('queue.connections.rabbitmq.user'),
            config('queue.connections.rabbitmq.password')
        );

        $channel = $conn->channel();
        $channel->queue_declare(
            env('RABBITMQ_QUEUE'),
            false,
            true,
            false,
            false
        );

        $handler = app(FcmNotificationHandlerInterface::class);

        $channel->basic_consume(
            env('RABBITMQ_QUEUE'),
            '',
            false,
            false,
            false,
            false,
            function (AMQPMessage $msg) use ($handler) {
                echo "Message received: {$msg->body}\n";

                try {
                    $payload = json_decode($msg->body, true);

                    $handler->process(
                        FcmMessage::fromArray($payload)
                    );

                    echo "Message processed\n";
                    $msg->ack();
                } catch (\Throwable $e) {
                    echo "Error processing message: {$e->getMessage()}\n";
                    $msg->ack();
                }
            }
        );

        while ($channel->is_consuming()) {
            $channel->wait();
        }
    }
}
