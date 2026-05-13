<?php

declare(strict_types = 1);

namespace App\Services;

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
        return $this->providers[$provider]
            ?? throw new \InvalidArgumentException("Unknown provider: {$provider}");
    }
}
