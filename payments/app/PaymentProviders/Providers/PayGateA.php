<?php

declare(strict_types = 1);

namespace App\PaymentProviders\Providers;

use App\Interfaces\PaymentProvider;
use App\PaymentProviders\DTOs\CallbackDTO;
use App\PaymentProviders\DTOs\CreatePaymentDTO;
use App\PaymentProviders\DTOs\PaymentResponseDTO;
use App\PaymentProviders\Mappers\Mapper;
use GuzzleHttp\Client;

class PayGateA implements PaymentProvider
{
    public function __construct(
        private readonly Mapper $mapper,
        private readonly Client $httpClient,
    ) {
    }

    public function createPayment(CreatePaymentDTO $dto): PaymentResponseDTO
    {
        /** todo: because we don't have a real payment provider, we'll just return a fake response for now */
        /*$response = $this->httpClient->post('/external/paygate-a/create', [
            'json' => $this->mapper->toRequest($dto),
        ]);

        $data = json_decode($response->getBody()->getContents(), true);*/

        $paymentId = 'a-' . random_int(10000, 99999);
        $data = [
            'payment_id' => $paymentId,
            'status' => 'new',
            'payment_url' => 'https://paygate-a.test/external/payment/' . $paymentId,
        ];

        return $this->mapper->toResponseDTO($data);
    }

    public function handleCallback(array $rawData): CallbackDTO
    {
        return $this->mapper->toCallbackDTO($rawData);
    }
    
    public function getCallbackRules(): array
    {
        return [
            'payment_id' => ['required', 'string'],
            'merchant_order_id' => ['required', 'string'],
            'status' => ['required', 'string', 'in:new,paid,rejected'],
        ];
    }
}
