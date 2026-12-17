<?php

namespace Tests\Feature;

use App\Models\RewardItem;
use App\Models\User;
use Database\Seeders\RewardItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RewardItemTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_reward_items_table_exists_after_migrate(): void
    {
        $this->assertTrue(Schema::hasColumns('reward_items', [
            'id', 'name', 'description', 'points_cost', 'stock', 'image_url', 'is_active',
        ]));
    }

    public function test_admin_can_list_reward_items(): void
    {
        RewardItem::factory()->create(['name' => 'Beras Uji']);

        $this->actingAs($this->admin())->get(route('admin.reward-items.index'))
            ->assertOk()->assertSee('Beras Uji');
    }

    public function test_admin_can_store_reward_item(): void
    {
        $this->actingAs($this->admin())->post(route('admin.reward-items.store'), [
            'name' => 'Gula 1 kg', 'points_cost' => 150, 'stock' => 10, 'is_active' => '1',
        ])->assertRedirect(route('admin.reward-items.index'));

        $this->assertDatabaseHas('reward_items', ['name' => 'Gula 1 kg', 'points_cost' => 150, 'is_active' => true]);
    }

    public function test_store_validates_input(): void
    {
        $this->actingAs($this->admin())->post(route('admin.reward-items.store'), [
            'name' => '', 'points_cost' => 0, 'stock' => -1,
        ])->assertSessionHasErrors(['name', 'points_cost', 'stock']);
    }

    public function test_admin_can_update_and_delete_reward_item(): void
    {
        $admin = $this->admin();
        $item = RewardItem::factory()->create();

        $this->actingAs($admin)->put(route('admin.reward-items.update', $item), [
            'name' => 'Nama Baru', 'points_cost' => 99, 'stock' => 5,
        ])->assertRedirect(route('admin.reward-items.index'));
        $this->assertDatabaseHas('reward_items', ['id' => $item->id, 'name' => 'Nama Baru', 'is_active' => false]);

        $this->actingAs($admin)->delete(route('admin.reward-items.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('reward_items', ['id' => $item->id]);
    }

    public function test_warga_cannot_manage_reward_items(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);

        $this->actingAs($warga)->get(route('admin.reward-items.index'))->assertForbidden();
        $this->actingAs($warga)->post(route('admin.reward-items.store'), [])->assertForbidden();
    }

    public function test_warga_sees_active_items_in_catalog(): void
    {
        $warga = User::factory()->create(['role' => 'warga']);
        RewardItem::factory()->create(['name' => 'Item Aktif']);
        RewardItem::factory()->inactive()->create(['name' => 'Item Mati']);

        $this->actingAs($warga)->get(route('catalog'))
            ->assertOk()->assertSee('Item Aktif')->assertDontSee('Item Mati');
    }

    public function test_scopes_filter_active_and_available_items(): void
    {
        RewardItem::factory()->create(['name' => 'Ada', 'stock' => 5]);
        RewardItem::factory()->outOfStock()->create(['name' => 'Habis']);
        RewardItem::factory()->inactive()->create(['name' => 'Mati', 'stock' => 5]);

        $this->assertSame(2, RewardItem::active()->count());
        $this->assertSame(['Ada'], RewardItem::available()->pluck('name')->all());
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(RewardItemSeeder::class);
        $first = RewardItem::count();
        $this->seed(RewardItemSeeder::class);

        $this->assertGreaterThan(0, $first);
        $this->assertSame($first, RewardItem::count());
    }
}
