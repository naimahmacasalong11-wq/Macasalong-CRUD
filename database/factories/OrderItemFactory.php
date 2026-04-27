<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => null,
            'product_id' => null,
            'quantity' => fake()->numberBetween(1, 5),
            'price' => fake()->numberBetween(100, 1000),
            'subtotal' => fake()->numberBetween(100, 5000),
        ];
    }
}