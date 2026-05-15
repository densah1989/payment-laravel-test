<?php

namespace Database\Factories;

use App\Enums\Currency;
use App\Enums\PaymentStatus;
use App\Enums\Provider;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_id' => Order::factory(),
            'external_id' => $this->faker->bothify('a-#####'),
            'status' => PaymentStatus::PENDING->value,
            'amount' => $this->faker->numberBetween(100, 100000),
            'currency' => Currency::USD->value,
            'notes' => $this->faker->sentence(),
            'payment_url' => $this->faker->url(),
            'provider' => Provider::A->value,
        ];
    }
}
