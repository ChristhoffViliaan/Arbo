<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => Str::title(fake()->unique()->words(3, true)),
            'description' => fake()->sentence(),
            'image' => 'products/Moulding.png',
            'unit_price' => fake()->numberBetween(10, 500) * 1000,
            'quantity' => fake()->numberBetween(0, 100),
            'show_price' => fake()->boolean(),
        ];
    }
}
