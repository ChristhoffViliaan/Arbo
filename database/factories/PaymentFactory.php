<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sales_order_id' => SalesOrder::factory(),
            'amount' => fake()->numberBetween(10, 500) * 1000,
            'payment_method' => fake()->randomElement(['cash', 'bank_transfer', 'qris']),
            'payment_date' => fake()->date(),
            'reference' => fake()->numerify('PAY-######'),
            'status' => 'pending',
            'notes' => null,
        ];
    }
}
