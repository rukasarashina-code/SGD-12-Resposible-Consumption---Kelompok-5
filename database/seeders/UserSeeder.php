<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@trashpoint.test'], [
            'name' => 'Admin Trashpoint', 'password' => 'password', 'role' => 'admin',
            'phone' => '081200000000', 'address' => 'Bank Sampah Pusat',
        ]);

        foreach ([
            ['Siti Aminah', 'siti@trashpoint.test', 'Sidoarjo'],
            ['Budi Santoso', 'budi@trashpoint.test', 'Gedangan'],
            ['Dewi Lestari', 'dewi@trashpoint.test', 'Waru'],
        ] as [$name, $email, $addr]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name, 'password' => 'password', 'role' => 'warga',
                'phone' => '0812'.random_int(10000000, 99999999), 'address' => $addr,
            ]);
        }
    }
}
