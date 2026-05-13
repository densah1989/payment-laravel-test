<?php

declare(strict_types = 1);

namespace App\PaymentProviders\Mappers;

use App\PaymentProviders\DTOs\CallbackDTO;
use App\PaymentProviders\DTOs\CreatePaymentDTO;
use App\PaymentProviders\DTOs\PaymentResponseDTO;

interface Mapper
{
    public function toRequest(CreatePaymentDTO $dto): array;

    public function toResponseDTO(array $response): PaymentResponseDTO;

    public function toCallbackDTO(array $rawData): CallbackDTO;
}
