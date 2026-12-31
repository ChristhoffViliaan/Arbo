<?php

namespace Database\Factories;

use App\Models\ReceiveProduct;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReceiveProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'order_number' => fake()->unique()->numerify('RP-######'),
            'total_amount' => 0,
            'order_date' => fake()->date(),
            'status' => 'pending',
        ];
    }
}
