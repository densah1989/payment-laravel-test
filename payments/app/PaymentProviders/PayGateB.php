<?php

namespace App\PaymentProviders;

use App\Interfaces\PaymentProvider;
use App\PaymentProviders\Mappers\Mapper;

class PayGateB implements PaymentProvider
{
    public function __construct(
        private Mapper $mapper
    ) {}
}
