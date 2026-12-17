<?php

namespace App\Models;

use Database\Factories\RewardItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RewardItem extends Model
{
    /** @use HasFactory<RewardItemFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'points_cost',
        'stock',
        'image_url',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'points_cost' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke Redemption. Hanya aktif jika model App\Models\Redemption
     * sudah ada di project (dibuat di branch/fitur redemptions).
     */
    public function redemptions(): HasMany
    {
        return $this->hasMany(Redemption::class);
    }

    /**
     * Hanya reward yang aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Reward yang aktif dan masih ada stok.
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->active()->where('stock', '>', 0);
    }

    public function isAvailable(): bool
    {
        return $this->is_active && $this->stock > 0;
    }
}
