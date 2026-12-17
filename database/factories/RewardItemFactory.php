<?php

namespace Database\Factories;

use App\Models\RewardItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RewardItem>
 */
class RewardItemFactory extends Factory
{
    protected $model = RewardItem::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(12),
            'points_cost' => fake()->numberBetween(50, 1000),
            'stock' => fake()->numberBetween(0, 100),
            'image_url' => null,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn () => ['stock' => 0]);
    }
}
