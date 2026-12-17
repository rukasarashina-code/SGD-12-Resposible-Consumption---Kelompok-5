<?php

namespace Database\Seeders;

use App\Models\Redemption;
use App\Models\RewardItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class RedemptionSeeder extends Seeder
{
    public function run(): void
    {
        if (Redemption::exists()) {
            return;
        }

        $admin = User::where('role', 'admin')->first();
        $siti = User::where('email', 'siti@trashpoint.test')->first();
        $budi = User::where('email', 'budi@trashpoint.test')->first();

        // Siti (±1.170 poin): 1 sudah diambil, 1 masih menunggu
        $done = Redemption::place($siti, RewardItem::where('name', 'Beras Premium 5 kg')->value('id'), 1);
        $done->complete($admin);
        Redemption::place($siti, RewardItem::where('name', 'Minyak Goreng 1 L')->value('id'), 2);

        // Budi (±560 poin): 1 menunggu
        Redemption::place($budi, RewardItem::where('name', 'Gula Pasir 1 kg')->value('id'), 1);
    }
}
