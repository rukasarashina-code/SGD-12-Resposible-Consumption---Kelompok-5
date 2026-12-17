<?php

namespace Database\Seeders;

use App\Models\RewardItem;
use Illuminate\Database\Seeder;

class RewardItemSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Beras Premium 5 kg', 'Beras pulen kemasan 5 kg.', 650, 40],
            ['Minyak Goreng 1 L', 'Minyak goreng kemasan pouch.', 160, 60],
            ['Gula Pasir 1 kg', 'Gula pasir kemasan 1 kg.', 170, 50],
            ['Telur Ayam 1 kg', 'Telur ayam negeri segar.', 280, 30],
            ['Mi Instan (5 bungkus)', 'Paket mi instan goreng.', 60, 100],
            ['Sabun Cuci Piring', 'Sabun cuci piring refill 800 ml.', 90, 3],
        ];

        foreach ($rows as [$name, $desc, $cost, $stock]) {
            RewardItem::updateOrCreate(['name' => $name], [
                'description' => $desc, 'points_cost' => $cost, 'stock' => $stock, 'is_active' => true,
            ]);
        }
    }
}
