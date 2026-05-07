<?php

namespace App\Interfaces;

use App\PaymentProviders\DTOs\CallbackDTO;
use App\PaymentProviders\DTOs\CreatePaymentDTO;
use App\PaymentProviders\DTOs\PaymentResponseDTO;

interface PaymentProvider
{
    public function createPayment(CreatePaymentDTO $dto): PaymentResponseDTO;

    public function handleCallback(array $rawData): CallbackDTO;
}
