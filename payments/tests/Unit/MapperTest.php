<?php

declare(strict_types = 1);

namespace Tests\Unit;

use App\Enums\PaymentStatus;
use App\PaymentProviders\Mappers\PayGateAMapper;
use App\PaymentProviders\Mappers\PayGateBMapper;
use Tests\TestCase;

class MapperTest extends TestCase
{
    public function test_paygate_a_maps_response_to_dto(): void
    {
        $mapper = new PayGateAMapper();

        $dto = $mapper->toResponseDTO([
            'payment_id' => 'a-12345',
            'status' => 'new',
            'payment_url' => 'https://paygate-a.test/pay/a-12345',
        ]);

        $this->assertEquals('a-12345', $dto->getExternalId());
        $this->assertEquals(PaymentStatus::PENDING, $dto->getStatus());
        $this->assertEquals('https://paygate-a.test/pay/a-12345', $dto->getPaymentUrl());
    }

    public function test_paygate_a_maps_callback_to_dto(): void
    {
        $mapper = new PayGateAMapper();

        $dto = $mapper->toCallbackDTO([
            'payment_id' => 'a-12345',
            'merchant_order_id' => '1',
            'status' => 'paid',
        ]);

        $this->assertEquals('a-12345', $dto->getExternalId());
        $this->assertEquals(PaymentStatus::SUCCESS, $dto->getStatus());
    }

    public function test_paygate_b_maps_response_to_dto(): void
    {
        $mapper = new PayGateBMapper();

        $dto = $mapper->toResponseDTO([
            'id' => 'b-777',
            'state' => 'created',
            'redirect_url' => 'https://paygate-b.test/checkout/b-777',
        ]);

        $this->assertEquals('b-777', $dto->getExternalId());
        $this->assertEquals(PaymentStatus::PENDING, $dto->getStatus());
    }

    public function test_paygate_a_throws_on_unknown_status(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $mapper = new PayGateAMapper();
        $mapper->toCallbackDTO([
            'payment_id' => 'a-12345',
            'merchant_order_id' => '1',
            'status' => 'unknown',
        ]);
    }
}
