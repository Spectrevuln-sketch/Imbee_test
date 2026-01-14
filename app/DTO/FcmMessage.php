<?php

namespace App\DTO;

use InvalidArgumentException;

class FcmMessage
{
    public function __construct(
        public string $identifier,
        public string $type,
        public string $deviceId,
        public string $text
    ) {}

    public static function fromArray(array $data): self
    {
        foreach (['identifier','type','deviceId','text'] as $field) {
            if (!isset($data[$field]) || !is_string($data[$field])) {
                throw new InvalidArgumentException('Invalid message format');
            }
        }

        return new self(
            $data['identifier'],
            $data['type'],
            $data['deviceId'],
            $data['text']
        );
    }
}
