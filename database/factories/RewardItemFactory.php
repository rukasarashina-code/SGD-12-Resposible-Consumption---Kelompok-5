<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RewardItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->unique()->words(2, true)),
            'description' => fake()->sentence(),
            'points_cost' => fake()->numberBetween(50, 700),
            'stock' => fake()->numberBetween(5, 50),
            'is_active' => true,
        ];
    }
}
