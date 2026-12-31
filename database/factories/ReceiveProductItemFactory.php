<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ReceiveProduct;
use App\Models\ReceiveProductItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReceiveProductItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'receive_product_id' => ReceiveProduct::factory(),
            'product_id' => Product::factory(),
            'quantity' => fake()->numberBetween(1, 20),
            'unit_price' => fake()->numberBetween(10, 500) * 1000,
            'subtotal' => fn (array $attributes) => $attributes['quantity'] * $attributes['unit_price'],
        ];
    }
}
