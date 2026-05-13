<?php

declare(strict_types = 1);

namespace App\Services;

use App\Models\Payment;
use App\PaymentProviders\DTOs\CreatePaymentDTO;
use App\Repositories\PaymentRepository;

class PaymentService
{
    public function __construct(
        private readonly PaymentProviderResolver $resolver,
        private readonly PaymentRepository $repository,
    ) {
    }

    public function create(CreatePaymentDTO $dto): Payment
    {
        $provider = $this->resolver->resolve($dto->getProvider());

        $response = $provider->createPayment($dto);

        return $this->repository->store($dto, $response);
    }

    public function handleCallback(string $provider, array $rawData): Payment
    {
        $providerInstance = $this->resolver->resolve($provider);

        $callbackDTO = $providerInstance->handleCallback($rawData);

        $payment = $this->repository->findByExternalId($callbackDTO->getExternalId());

        return $this->repository->updateStatus($payment, $callbackDTO->getStatus());
    }
}
