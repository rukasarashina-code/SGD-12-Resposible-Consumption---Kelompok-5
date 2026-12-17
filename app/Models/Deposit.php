<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Deposit extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id', 'waste_category_id', 'weight_kg', 'verified_weight_kg', 'estimated_value',
        'points_earned', 'status', 'notes', 'verified_by', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'verified_weight_kg' => 'decimal:2',
            'estimated_value' => 'integer',
            'points_earned' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class, 'waste_category_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Verifikasi setoran: hitung poin & nilai ekonomi dari berat hasil timbang,
     * lalu tambahkan poin ke saldo warga — atomik dalam satu transaksi DB.
     */
    public function verify(User $admin, float $actualWeightKg): void
    {
        DB::transaction(function () use ($admin, $actualWeightKg) {
            $deposit = self::whereKey($this->id)->lockForUpdate()->firstOrFail();

            if (! $deposit->isPending()) {
                throw ValidationException::withMessages(['status' => 'Setoran ini sudah diproses sebelumnya.']);
            }

            $category = $deposit->category;
            $points = (int) floor($actualWeightKg * $category->points_per_kg);
            $value = (int) round($actualWeightKg * $category->price_per_kg);

            $deposit->update([
                'verified_weight_kg' => $actualWeightKg,
                'points_earned' => $points,
                'estimated_value' => $value,
                'status' => self::STATUS_VERIFIED,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            User::whereKey($deposit->user_id)->lockForUpdate()->firstOrFail()
                ->increment('points_balance', $points);
        });

        $this->refresh();
    }

    public function reject(User $admin, ?string $reason = null): void
    {
        if (! $this->isPending()) {
            throw ValidationException::withMessages(['status' => 'Setoran ini sudah diproses sebelumnya.']);
        }

        $this->update([
            'status' => self::STATUS_REJECTED,
            'notes' => $reason ?: $this->notes,
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);
    }
}
