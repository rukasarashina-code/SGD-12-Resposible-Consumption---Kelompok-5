<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WasteCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'price_per_kg', 'points_per_kg', 'is_active'];

    protected function casts(): array
    {
        return [
            'price_per_kg' => 'integer',
            'points_per_kg' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
