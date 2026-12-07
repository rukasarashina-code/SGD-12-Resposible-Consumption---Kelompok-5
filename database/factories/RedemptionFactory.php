<?php

namespace Database\Factories;

use App\Models\RewardItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class RedemptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'TP-'.strtoupper(Str::random(6)),
            'user_id' => User::factory(),
            'reward_item_id' => RewardItem::factory(),
            'quantity' => 1,
            'points_spent' => 100,
            'status' => 'pending',
        ];
    }
}
