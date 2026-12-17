<?php

namespace Tests\Feature;

use App\Models\RewardItem;
use Database\Seeders\RewardItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RewardItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_reward_items_table_exists_after_migrate(): void
    {
        $this->assertTrue(Schema::hasTable('reward_items'));
        $this->assertTrue(Schema::hasColumns('reward_items', [
            'id', 'name', 'description', 'points_cost', 'stock', 'image_url', 'is_active',
        ]));
    }

    public function test_index_lists_reward_items(): void
    {
        $item = RewardItem::factory()->create(['name' => 'Tumbler Uji']);

        $this->get(route('reward-items.index'))
            ->assertOk()
            ->assertSee('Tumbler Uji');
    }

    public function test_create_page_renders(): void
    {
        $this->get(route('reward-items.create'))->assertOk();
    }

    public function test_can_store_reward_item(): void
    {
        $this->post(route('reward-items.store'), [
            'name' => 'Tote Bag',
            'points_cost' => 150,
            'stock' => 10,
            'is_active' => '1',
        ])->assertRedirect(route('reward-items.index'));

        $this->assertDatabaseHas('reward_items', [
            'name' => 'Tote Bag',
            'points_cost' => 150,
            'is_active' => true,
        ]);
    }

    public function test_store_validates_input(): void
    {
        $this->post(route('reward-items.store'), [
            'name' => '',
            'points_cost' => 0,
            'stock' => -1,
        ])->assertSessionHasErrors(['name', 'points_cost', 'stock']);
    }

    public function test_show_and_edit_pages_render(): void
    {
        $item = RewardItem::factory()->create();

        $this->get(route('reward-items.show', $item))->assertOk()->assertSee($item->name);
        $this->get(route('reward-items.edit', $item))->assertOk();
    }

    public function test_can_update_reward_item(): void
    {
        $item = RewardItem::factory()->create(['is_active' => true]);

        $this->put(route('reward-items.update', $item), [
            'name' => 'Nama Baru',
            'points_cost' => 99,
            'stock' => 5,
            // is_active tidak dikirim => dianggap nonaktif
        ])->assertRedirect(route('reward-items.show', $item));

        $this->assertDatabaseHas('reward_items', [
            'id' => $item->id,
            'name' => 'Nama Baru',
            'is_active' => false,
        ]);
    }

    public function test_can_delete_reward_item(): void
    {
        $item = RewardItem::factory()->create();

        $this->delete(route('reward-items.destroy', $item))
            ->assertRedirect(route('reward-items.index'));

        $this->assertDatabaseMissing('reward_items', ['id' => $item->id]);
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
