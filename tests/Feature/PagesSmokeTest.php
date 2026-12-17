<?php

namespace Tests\Feature;

use App\Models\Deposit;
use App\Models\Redemption;
use App\Models\RewardItem;
use App\Models\User;
use App\Models\WasteCategory;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Memastikan seluruh halaman utama dapat dirender tanpa error Blade/route. */
class PagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_pages_render(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_register_and_login_flow(): void
    {
        $this->post(route('register'), [
            'name' => 'Warga Baru', 'email' => 'baru@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', ['email' => 'baru@example.com', 'role' => 'warga', 'points_balance' => 0]);
    }

    public function test_all_admin_pages_render_with_seed_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('role', 'admin')->first();
        $deposit = Deposit::first();
        $category = WasteCategory::first();
        $item = RewardItem::first();

        foreach ([
            route('dashboard'),
            route('deposits.index'),
            route('deposits.show', $deposit),
            route('waste-categories.index'),
            route('admin.waste-categories.create'),
            route('admin.waste-categories.edit', $category),
            route('admin.reward-items.index'),
            route('admin.reward-items.create'),
            route('admin.reward-items.edit', $item),
            route('admin.redemptions.index'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_all_warga_pages_render_with_seed_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $warga = User::where('email', 'siti@trashpoint.test')->first();

        foreach ([
            route('dashboard'),
            route('deposits.index'),
            route('deposits.create'),
            route('deposits.show', Deposit::where('user_id', $warga->id)->first()),
            route('waste-categories.index'),
            route('catalog'),
            route('redemptions.index'),
        ] as $url) {
            $this->actingAs($warga)->get($url)->assertOk();
        }

        $this->assertGreaterThan(0, Redemption::count());
    }
}
