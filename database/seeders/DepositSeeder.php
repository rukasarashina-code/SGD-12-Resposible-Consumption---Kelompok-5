<?php

namespace Database\Seeders;

use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class DepositSeeder extends Seeder
{
    public function run(): void
    {
        if (Deposit::exists()) {
            return;
        }

        $admin = User::where('role', 'admin')->first();
        $warga = User::where('role', 'warga')->get();
        $cat = fn (string $slug) => WasteCategory::where('slug', $slug)->first();

        $plan = [
            // [index warga, slug kategori, berat klaim, berat timbang (null = menunggu)]
            [0, 'botol-plastik-pet', 20, 20.5],
            [0, 'kaleng-aluminium', 5, 5],
            [1, 'kardus', 30, 28],
            [1, 'kertas-hvs-buku', 12, null],
            [2, 'besi-logam', 15, 15],
            [2, 'botol-kaca', 8, null],
        ];

        foreach ($plan as [$i, $slug, $claimed, $actual]) {
            $category = $cat($slug);
            $deposit = Deposit::create([
                'user_id' => $warga[$i]->id,
                'waste_category_id' => $category->id,
                'weight_kg' => $claimed,
                'estimated_value' => (int) round($claimed * $category->price_per_kg),
            ]);

            if ($actual !== null) {
                $deposit->verify($admin, (float) $actual);
            }
        }
    }
}
