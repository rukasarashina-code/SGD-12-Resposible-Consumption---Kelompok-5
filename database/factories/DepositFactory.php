<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepositFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'waste_category_id' => WasteCategory::factory(),
            'weight_kg' => fake()->randomFloat(2, 1, 30),
            'status' => 'pending',
            'notes' => null,
        ];
    }
}
