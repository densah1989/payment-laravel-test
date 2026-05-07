<?php

namespace App\PaymentProviders\Mappers;

use App\PaymentProviders\DTOs\CallbackDTO;
use App\PaymentProviders\DTOs\CreatePaymentDTO;
use App\PaymentProviders\DTOs\PaymentResponseDTO;

abstract class Mapper
{
    abstract public function toRequest(CreatePaymentDTO $dto): array;

    abstract public function toResponseDTO(array $response): PaymentResponseDTO;

    abstract public function toCallbackDTO(array $rawData): CallbackDTO;
}
