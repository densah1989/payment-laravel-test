<?php

namespace App\Services;

use App\Helpers\ProviderHelper;
use App\Interfaces\PaymentProvider;

class PaymentProviderResolver
{
    /**
     * @param  array<string, PaymentProvider>  $providers
     */
    public function __construct(
        private readonly array $providers,
    ) {
    }

    public function resolve(string $provider): PaymentProvider
    {
        $normalizedProvider = ProviderHelper::normalize($provider);

        return $this->providers[$normalizedProvider]
            ?? throw new \InvalidArgumentException("Unknown provider: {$normalizedProvider}");
    }
}
