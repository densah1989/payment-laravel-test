<?php

namespace App\Services;

use App\Interfaces\PaymentProvider;

readonly class PaymentProviderResolver
{
    public function __construct(
        private array $providers // ['paygate_a' => PayGateA, ...]
    ) {}

    public function resolve(string $provider): PaymentProvider
    {
        return $this->providers[$provider]
            ?? throw new \InvalidArgumentException("Unknown provider: $provider");
    }
}
