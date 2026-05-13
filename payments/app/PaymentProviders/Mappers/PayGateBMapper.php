<?php

declare(strict_types=1);

namespace App\PaymentProviders\Mappers;

use App\Enums\PaymentStatus;
use App\PaymentProviders\DTOs\CallbackDTO;
use App\PaymentProviders\DTOs\CreatePaymentDTO;
use App\PaymentProviders\DTOs\PaymentResponseDTO;

class PayGateBMapper implements Mapper
{
    private const array STATUS_MAP = [
        'created' => PaymentStatus::PENDING,
        'success' => PaymentStatus::SUCCESS,
        'error'   => PaymentStatus::FAILED,
    ];

    public function toRequest(CreatePaymentDTO $dto): array
    {
        return [
            'order' => (string)$dto->getOrderId(),
            'total' => (int)round($dto->getAmount() * 100),
            'currency_code' => $dto->getCurrency(),
            'note' => $dto->getDescription() ?? '',
        ];
    }

    public function toResponseDTO(array $response): PaymentResponseDTO
    {
        return PaymentResponseDTO::fromArray([
            'external_id' => $response['id'],
            'status' => $this->mapStatus($response['state']),
            'payment_url' => $response['redirect_url'],
        ]);
    }

    public function toCallbackDTO(array $rawData): CallbackDTO
    {
        return CallbackDTO::fromArray([
            'external_id' => $rawData['id'],
            'order_id' => $rawData['order'],
            'status' => $this->mapStatus($rawData['state']),
        ]);
    }

    private function mapStatus(string $status): PaymentStatus
    {
        return self::STATUS_MAP[$status]
            ?? throw new \InvalidArgumentException("Unknown PayGateB status: {$status}");
    }
}
