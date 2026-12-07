<?php

namespace Database\Seeders;

use App\Models\WasteCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WasteCategorySeeder extends Seeder
{
    public function run(): void
    {
        // 1 poin ≈ Rp 100 nilai sampah
        $rows = [
            ['Botol Plastik (PET)', 'Botol air mineral & minuman, tanpa tutup & label.', 3500, 35],
            ['Kardus', 'Kardus bersih dan kering, dilipat.', 2000, 20],
            ['Kertas HVS / Buku', 'Kertas putih, buku, dan koran bekas.', 1800, 18],
            ['Kaleng Aluminium', 'Kaleng minuman, dipipihkan.', 9000, 90],
            ['Besi & Logam', 'Besi tua, seng, dan logam non-aluminium.', 3000, 30],
            ['Botol Kaca', 'Botol kaca utuh, tidak pecah.', 500, 5],
            ['Plastik Campuran', 'Gelas plastik, ember, dan plastik keras lain.', 1200, 12],
        ];

        foreach ($rows as [$name, $desc, $price, $points]) {
            WasteCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $desc, 'price_per_kg' => $price, 'points_per_kg' => $points, 'is_active' => true]
            );
        }
    }
}
