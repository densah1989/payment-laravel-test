<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\PaymentProviders\DTOs\CreatePaymentDTO;
use App\PaymentProviders\DTOs\PaymentResponseDTO;

class PaymentRepository
{
    public function store(CreatePaymentDTO $dto, PaymentResponseDTO $response): Payment
    {
        $order = Order::findOrFail($dto->getOrderId());

        return Payment::create([
            'order_id' => $dto->getOrderId(),
            'user_id' => $order->user_id,
            'provider' => $dto->getProvider(),
            'external_id' => $response->getExternalId(),
            'status' => $response->getStatus(),
            'amount' => $dto->getAmount(),
            'currency' => $dto->getCurrency(),
            'payment_url' => $response->getPaymentUrl(),
        ]);
    }

    public function findByExternalId(string $externalId): Payment
    {
        return Payment::where('external_id', $externalId)->firstOrFail();
    }

    public function updateStatus(Payment $payment, PaymentStatus $status): Payment
    {
        $payment->update(['status' => $status]);

        return $payment->fresh();
    }
}
