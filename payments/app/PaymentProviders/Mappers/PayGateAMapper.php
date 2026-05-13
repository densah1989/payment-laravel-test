<?php

declare(strict_types = 1);

namespace App\PaymentProviders\Mappers;

use App\Enums\PaymentStatus;
use App\PaymentProviders\DTOs\CallbackDTO;
use App\PaymentProviders\DTOs\CreatePaymentDTO;
use App\PaymentProviders\DTOs\PaymentResponseDTO;

class PayGateAMapper implements Mapper
{
    private const array STATUS_MAP = [
        'new' => PaymentStatus::PENDING,
        'paid' => PaymentStatus::SUCCESS,
        'rejected' => PaymentStatus::FAILED,
    ];

    public function toRequest(CreatePaymentDTO $dto): array
    {
        return [
            'amount' => number_format($dto->getAmount(), 2, '.', ''),
            'currency' => $dto->getCurrency(),
            'merchant_order_id' => (string)$dto->getOrderId(),
        ];
    }

    public function toResponseDTO(array $response): PaymentResponseDTO
    {
        return PaymentResponseDTO::fromArray([
            'external_id' => $response['payment_id'],
            'status' => $this->mapStatus($response['status']),
            'payment_url' => $response['payment_url'],
        ]);
    }

    public function toCallbackDTO(array $rawData): CallbackDTO
    {
        return CallbackDTO::fromArray([
            'external_id' => $rawData['payment_id'],
            'order_id' => $rawData['merchant_order_id'],
            'status' => $this->mapStatus($rawData['status']),
        ]);
    }

    private function mapStatus(string $status): PaymentStatus
    {
        return self::STATUS_MAP[$status]
            ?? throw new \InvalidArgumentException("Unknown PayGateA status: {$status}");
    }
}
