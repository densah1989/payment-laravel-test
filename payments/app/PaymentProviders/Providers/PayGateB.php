<?php

declare(strict_types = 1);

namespace App\PaymentProviders\Providers;

use App\Interfaces\PaymentProvider;
use App\PaymentProviders\DTOs\CallbackDTO;
use App\PaymentProviders\DTOs\CreatePaymentDTO;
use App\PaymentProviders\DTOs\PaymentResponseDTO;
use App\PaymentProviders\Mappers\Mapper;
use GuzzleHttp\Client;

class PayGateB implements PaymentProvider
{
    public function __construct(
        private readonly Mapper $mapper,
        private readonly Client $httpClient,
    ) {
    }

    public function createPayment(CreatePaymentDTO $dto): PaymentResponseDTO
    {
        /** todo: because we don't have a real payment provider, we'll just return a fake response for now */
        /*$response = $this->httpClient->post('/external/paygate-b/create', [
            'json' => $this->mapper->toRequest($dto),
        ]);

        $data = json_decode($response->getBody()->getContents(), true);*/

        $paymentId = 'b-' . random_int(100, 999);
        $data = [
            'id' => $paymentId,
            'state' => 'created',
            'redirect_url' => 'https://paygate-b.test/external/payment/' . $paymentId,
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
            'id' => ['required', 'string'],
            'order' => ['required', 'string'],
            'state' => ['required', 'string', 'in:created,success,error'],
        ];
    }
}
