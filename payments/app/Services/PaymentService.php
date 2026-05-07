<?php

namespace App\Services;

use App\Models\Payment;
use App\PaymentProviders\DTOs\CreatePaymentDTO;
use App\PaymentProviders\DTOs\PaymentResponseDTO;

class PaymentService
{
    public function __construct(
        private readonly PaymentProviderResolver $resolver,
    ) {
    }

    public function create(CreatePaymentDTO $dto): Payment
    {
        $provider = $this->resolver->resolve($dto->getProvider());

        $response = $provider->createPayment($dto);

        return $this->storePayment($dto, $response);
    }

    public function handleCallback(string $provider, array $rawData): Payment
    {
        $providerInstance = $this->resolver->resolve($provider);

        $callbackDTO = $providerInstance->handleCallback($rawData);

        $payment = Payment::where('external_id', $callbackDTO->getExternalId())
                          ->firstOrFail();

        $payment->update([
            'status' => $callbackDTO->getStatus(),
        ]);

        return $payment->fresh();
    }

    private function storePayment(CreatePaymentDTO $dto, PaymentResponseDTO $response): Payment
    {
        return Payment::create(attributes: [
            'order_id' => $dto->getOrderId(),
            'user_id' => $dto->getUserId(),
            'provider' => $dto->getProvider(),
            'external_id' => $response->getExternalId(),
            'status' => $response->getStatus(),
            'amount' => $dto->getAmount(),
            'currency' => $dto->getCurrency(),
            'payment_url' => $response->getPaymentUrl(),
            'notes' => $dto->getDescription() ?? '',
        ]);
    }
}
