<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\SalesHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SalesHistoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'product_id' => Product::factory(),
            'movement_type' => 'receive',
            'quantity_changed' => fake()->numberBetween(1, 20),
            'previous_quantity' => fake()->numberBetween(0, 100),
            'new_quantity' => fn (array $attributes) => $attributes['previous_quantity'] + $attributes['quantity_changed'],
            'notes' => null,
        ];
    }
}
