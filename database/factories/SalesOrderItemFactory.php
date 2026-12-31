<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class SalesOrderItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sales_order_id' => SalesOrder::factory(),
            'product_id' => Product::factory(),
            'quantity' => fake()->numberBetween(1, 20),
            'unit_price' => fake()->numberBetween(10, 500) * 1000,
            'subtotal' => fn (array $attributes) => $attributes['quantity'] * $attributes['unit_price'],
        ];
    }
}
