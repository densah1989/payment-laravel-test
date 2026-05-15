<?php

declare(strict_types = 1);

namespace Tests\Feature;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CreatePaymentTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_creates_payment_with_paygate_a(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $response = $this->postJson('/api/payments', [
            'provider' => 'paygate_a',
            'amount' => '100.00',
            'currency' => 'USD',
            'order_id' => $order->id,
            'description' => 'Test payment',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'id',
                     'provider',
                     'external_id',
                     'status',
                     'payment_url',
                 ])
                 ->assertJsonFragment([
                     'provider' => 'paygate_a',
                     'status' => PaymentStatus::PENDING->value,
                 ]);

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'provider' => 'paygate_a',
        ]);
    }

    public function test_creates_payment_with_paygate_b(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $response = $this->postJson('/api/payments', [
            'provider' => 'paygate_b',
            'amount' => '200.00',
            'currency' => 'USD',
            'order_id' => $order->id,
            'description' => 'Test payment',
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment([
                     'provider' => 'paygate_b',
                     'status' => PaymentStatus::PENDING->value,
                 ]);
    }

    public function test_validation_fails_with_unknown_provider(): void
    {
        $response = $this->postJson('/api/payments', [
            'provider' => 'unknown_provider',
            'amount' => '100.00',
            'currency' => 'USD',
            'order_id' => 1,
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['provider']);
    }

    public function test_validation_fails_with_missing_fields(): void
    {
        $response = $this->postJson('/api/payments', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['provider', 'amount', 'currency', 'order_id']);
    }

    public function test_validation_fails_with_nonexistent_order(): void
    {
        $response = $this->postJson('/api/payments', [
            'provider' => 'paygate_a',
            'amount' => '100.00',
            'currency' => 'USD',
            'order_id' => 99999,
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['order_id']);
    }
}
