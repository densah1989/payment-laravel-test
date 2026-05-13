<?php

declare(strict_types=1);

namespace App\PaymentProviders\DTOs;

use App\Enums\PaymentStatus;

class PaymentResponseDTO
{
    public function __construct(
        private readonly string $externalId,
        private readonly PaymentStatus $status,
        private readonly string $paymentUrl,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            externalId: $data['external_id'],
            status: $data['status'],
            paymentUrl: $data['payment_url'],
        );
    }

    public function getExternalId(): string
    {
        return $this->externalId;
    }
    
    public function getStatus(): PaymentStatus
    {
        return $this->status;
    }

    public function getPaymentUrl(): string
    {
        return $this->paymentUrl;
    }
}
