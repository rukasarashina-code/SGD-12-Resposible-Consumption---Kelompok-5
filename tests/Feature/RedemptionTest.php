<?php

namespace Tests\Feature;

use App\Models\Redemption;
use App\Models\RewardItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedemptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_can_redeem_points_for_item(): void
    {
        $warga = User::factory()->create(['role' => 'warga', 'points_balance' => 500]);
        $item = RewardItem::factory()->create(['points_cost' => 200, 'stock' => 5]);

        $this->actingAs($warga)
            ->post(route('redemptions.store'), ['reward_item_id' => $item->id, 'quantity' => 2])
            ->assertRedirect(route('redemptions.index'));

        $this->assertSame(100, $warga->fresh()->points_balance);
        $this->assertSame(3, $item->fresh()->stock);
        $this->assertDatabaseHas('redemptions', ['user_id' => $warga->id, 'points_spent' => 400, 'status' => 'pending']);
    }

    public function test_redemption_fails_when_points_insufficient(): void
    {
        $warga = User::factory()->create(['role' => 'warga', 'points_balance' => 50]);
        $item = RewardItem::factory()->create(['points_cost' => 200, 'stock' => 5]);

        $this->actingAs($warga)
            ->post(route('redemptions.store'), ['reward_item_id' => $item->id, 'quantity' => 1])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(50, $warga->fresh()->points_balance);
        $this->assertSame(5, $item->fresh()->stock);
        $this->assertDatabaseCount('redemptions', 0);
    }

    public function test_admin_cancel_refunds_points_and_restores_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $warga = User::factory()->create(['role' => 'warga', 'points_balance' => 300]);
        $item = RewardItem::factory()->create(['points_cost' => 100, 'stock' => 4]);

        $redemption = Redemption::place($warga, $item->id, 2);
        $this->assertSame(100, $warga->fresh()->points_balance);

        $this->actingAs($admin)
            ->post(route('admin.redemptions.cancel', $redemption), ['reason' => 'Stok rusak'])
            ->assertRedirect();

        $this->assertSame(300, $warga->fresh()->points_balance);
        $this->assertSame(4, $item->fresh()->stock);
        $this->assertSame('cancelled', $redemption->fresh()->status);
    }
}
