<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'method' => fake()->randomElement(['credit_card', 'debit_card', 'paypal', 'bank_transfer', 'cash_on_delivery']),
            'amount' => fake()->randomFloat(2, 5, 2500),
            'status' => fake()->randomElement(['pending', 'approved', 'declined', 'refunded']),
            'paid_at' => fake()->optional(0.8)->dateTimeBetween('-1 year'),
        ];
    }
}

