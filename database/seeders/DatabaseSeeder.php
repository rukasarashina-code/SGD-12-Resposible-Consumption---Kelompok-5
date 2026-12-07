<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            WasteCategorySeeder::class,  // Basun
            RewardItemSeeder::class,     // Hakim
            DepositSeeder::class,        // Krisna
            RedemptionSeeder::class,     // Khorin & Zidane
        ]);
    }
}
