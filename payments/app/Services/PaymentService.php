<?php

namespace App\Services;

class PaymentService
{
    public function __construct(
        private PaymentProviderResolver $resolver
    ) {}
}
