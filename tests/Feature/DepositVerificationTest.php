<?php

namespace Tests\Feature;

use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepositVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function makeDeposit(): array
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $warga = User::factory()->create(['role' => 'warga']);
        $category = WasteCategory::factory()->create(['price_per_kg' => 1000, 'points_per_kg' => 10]);
        $deposit = Deposit::factory()->create([
            'user_id' => $warga->id, 'waste_category_id' => $category->id, 'weight_kg' => 5,
        ]);

        return [$admin, $warga, $deposit];
    }

    public function test_admin_verification_adds_points_to_warga(): void
    {
        [$admin, $warga, $deposit] = $this->makeDeposit();

        $this->actingAs($admin)
            ->post(route('admin.deposits.verify', $deposit), ['verified_weight_kg' => 5.5])
            ->assertRedirect();

        $this->assertSame(55, $warga->fresh()->points_balance);
        $this->assertSame('verified', $deposit->fresh()->status);
        $this->assertSame(5500, $deposit->fresh()->estimated_value);
    }

    public function test_deposit_cannot_be_verified_twice(): void
    {
        [$admin, $warga, $deposit] = $this->makeDeposit();

        $this->actingAs($admin)->post(route('admin.deposits.verify', $deposit), ['verified_weight_kg' => 5]);
        $this->actingAs($admin)->post(route('admin.deposits.verify', $deposit), ['verified_weight_kg' => 5])
            ->assertSessionHasErrors('status');

        $this->assertSame(50, $warga->fresh()->points_balance);
    }

    public function test_warga_cannot_verify_deposit(): void
    {
        [, $warga, $deposit] = $this->makeDeposit();

        $this->actingAs($warga)
            ->post(route('admin.deposits.verify', $deposit), ['verified_weight_kg' => 5])
            ->assertForbidden();
    }
}
