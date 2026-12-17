<?php

namespace Tests\Feature;

use App\Models\Deposit;
use App\Models\RewardItem;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_open_auth_forms_but_not_dashboard(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_warga_can_open_their_pages_but_not_admin_pages(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);
        $deposit = Deposit::factory()->create(['user_id' => $warga->id]);
        RewardItem::factory()->create();

        $this->actingAs($warga);

        foreach (['/dashboard', '/deposits', '/deposits/create', '/deposits/'.$deposit->id, '/waste-categories', '/catalog', '/redemptions'] as $path) {
            $this->get($path)->assertOk();
        }

        foreach (['/admin/reward-items', '/admin/waste-categories/create', '/admin/redemptions'] as $path) {
            $this->get($path)->assertForbidden();
        }
    }

    public function test_admin_can_open_management_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = WasteCategory::factory()->create();
        $item = RewardItem::factory()->create();

        $this->actingAs($admin);

        foreach (['/dashboard', '/deposits', '/waste-categories', '/admin/waste-categories/create', '/admin/waste-categories/'.$category->id.'/edit', '/admin/reward-items', '/admin/reward-items/create', '/admin/reward-items/'.$item->id.'/edit', '/admin/redemptions'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_registration_cannot_set_admin_role_or_points(): void
    {
        $this->post('/register', [
            'name' => 'Warga Baru',
            'email' => 'warga@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'admin',
            'points_balance' => 100000,
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'warga@example.test',
            'role' => 'warga',
            'points_balance' => 0,
        ]);
    }

    public function test_valid_credentials_allow_login_and_logout(): void
    {
        User::factory()->create(['email' => 'warga@example.test', 'password' => 'password']);

        $this->post('/login', [
            'email' => 'warga@example.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertOk();
        $this->post('/logout')->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
    }
}
