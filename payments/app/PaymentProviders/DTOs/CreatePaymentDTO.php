<?php

namespace App\PaymentProviders\DTOs;

use App\Http\Requests\CreatePaymentRequest;
use App\Models\Order;

class CreatePaymentDTO
{
    public function __construct(
        private readonly string $provider,
        private readonly float $amount,
        private readonly string $currency,
        private readonly int $orderId,
        private readonly int $userId,
        private readonly ?string $description = null,
    ) {
    }

    public static function fromRequest(CreatePaymentRequest $request): self
    {
        $userId = Order::where('id', $request->input('order_id'))->value('user_id');

        return new self(
            provider: $request->input('provider'),
            amount: (float)$request->input('amount'),
            currency: $request->input('currency'),
            orderId: (int)$request->input('order_id'),
            userId: (int)$userId,
            description: $request->input('description'),
        );
    }

    public function getProvider(): string
    {
        return $this->provider;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getOrderId(): int
    {
        return $this->orderId;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

}
