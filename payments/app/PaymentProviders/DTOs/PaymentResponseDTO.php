<?php

namespace App\PaymentProviders\DTOs;

class PaymentResponseDTO
{
    public function __construct(
        private readonly string $externalId,
        private readonly string $status,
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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getPaymentUrl(): string
    {
        return $this->paymentUrl;
    }
}
