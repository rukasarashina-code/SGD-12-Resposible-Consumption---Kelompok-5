<?php

namespace Database\Seeders;

use App\Models\RewardItem;
use Illuminate\Database\Seeder;

class RewardItemSeeder extends Seeder
{
    /**
     * Seed reward ramah lingkungan (SDG 12 - Responsible Consumption).
     */
    public function run(): void
    {
        $items = [
            ['name' => 'Tumbler Stainless Steel', 'description' => 'Tumbler 500 ml pengganti botol plastik sekali pakai.', 'points_cost' => 300, 'stock' => 25],
            ['name' => 'Tote Bag Kanvas', 'description' => 'Tas belanja kanvas yang bisa dipakai berulang kali.', 'points_cost' => 150, 'stock' => 50],
            ['name' => 'Sedotan Stainless Set', 'description' => 'Satu set sedotan stainless beserta sikat pembersih.', 'points_cost' => 100, 'stock' => 60],
            ['name' => 'Kotak Makan Bambu', 'description' => 'Kotak makan dari serat bambu, bebas plastik.', 'points_cost' => 250, 'stock' => 20],
            ['name' => 'Bibit Pohon', 'description' => 'Bibit pohon untuk ditanam di rumah atau lingkungan sekitar.', 'points_cost' => 80, 'stock' => 100],
            ['name' => 'Voucher Toko Isi Ulang', 'description' => 'Voucher belanja di toko curah / isi ulang (refill).', 'points_cost' => 200, 'stock' => 40],
        ];

        foreach ($items as $item) {
            RewardItem::updateOrCreate(['name' => $item['name']], $item + ['is_active' => true]);
        }
    }
}
