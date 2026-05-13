<?php

declare(strict_types = 1);

namespace App\PaymentProviders\DTOs;

use App\Enums\PaymentStatus;

class CallbackDTO
{
    public function __construct(
        private readonly string $externalId,
        private readonly string $orderId,
        private readonly PaymentStatus $status,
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

    public function getStatus(): PaymentStatus
    {
        return $this->status;
    }
}
