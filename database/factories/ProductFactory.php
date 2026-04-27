<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'price' => fake()->numberBetween(100, 1000),
            'stock' => fake()->numberBetween(10, 100),
            'description' => fake()->sentence(),
        ];
    }
}