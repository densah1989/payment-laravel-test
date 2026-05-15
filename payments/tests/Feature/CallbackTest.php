<?php

declare(strict_types = 1);

namespace Tests\Feature;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CallbackTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function createPayment(string $provider, string $externalId): Payment
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        return Payment::factory()->create([
            'provider' => $provider,
            'external_id' => $externalId,
            'order_id' => $order->id,
            'user_id' => $user->id,
            'status' => PaymentStatus::PENDING,
        ]);
    }

    public function test_paygate_a_callback_updates_status_to_success(): void
    {
        $payment = $this->createPayment('paygate_a', 'a-12345');

        $response = $this->postJson('/api/callbacks/paygate_a', [
            'payment_id' => 'a-12345',
            'merchant_order_id' => (string)$payment->order_id,
            'status' => 'paid',
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['status' => PaymentStatus::SUCCESS->value]);

        $this->assertDatabaseHas('payments', [
            'external_id' => 'a-12345',
            'status' => PaymentStatus::SUCCESS->value,
        ]);
    }

    public function test_paygate_a_callback_updates_status_to_failed(): void
    {
        $payment = $this->createPayment('paygate_a', 'a-12345');

        $response = $this->postJson('/api/callbacks/paygate_a', [
            'payment_id' => 'a-12345',
            'merchant_order_id' => (string)$payment->order_id,
            'status' => 'rejected',
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['status' => PaymentStatus::FAILED->value]);
    }

    public function test_paygate_b_callback_updates_status_to_success(): void
    {
        $payment = $this->createPayment('paygate_b', 'b-777');

        $response = $this->postJson('/api/callbacks/paygate_b', [
            'id' => 'b-777',
            'order' => (string)$payment->order_id,
            'state' => 'success',
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['status' => PaymentStatus::SUCCESS->value]);
    }

    public function test_callback_validation_fails_with_invalid_status(): void
    {
        $response = $this->postJson('/api/callbacks/paygate_a', [
            'payment_id' => 'a-12345',
            'merchant_order_id' => '1',
            'status' => 'invalid_status',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['status']);
    }
}
