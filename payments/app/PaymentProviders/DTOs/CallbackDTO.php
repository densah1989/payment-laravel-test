<?php

namespace App\PaymentProviders\DTOs;

class CallbackDTO
{
    public function __construct(
        private readonly string $externalId,
        private readonly string $orderId,
        private readonly string $status,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            externalId: $data['external_id'],
            orderId: $data['order_id'],
            status: $data['status'],
        );
    }

    public function getExternalId(): string
    {
        return $this->externalId;
    }

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}
