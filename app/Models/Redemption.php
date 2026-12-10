<?php

namespace App\Models;

use App\Models\Concerns\HandlesRedemptionProcessing;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Redemption extends Model
{
    use HasFactory, HandlesRedemptionProcessing; // complete() & cancel() -> milik Zidane

    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'code', 'user_id', 'reward_item_id', 'quantity', 'points_spent',
        'status', 'notes', 'processed_by', 'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'points_spent' => 'integer',
            'processed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(RewardItem::class, 'reward_item_id');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Penukaran poin oleh warga. Saldo poin dipotong & stok dikurangi
     * secara atomik; baris user & item dikunci untuk mencegah race condition.
     */
    public static function place(User $user, int $rewardItemId, int $quantity): self
    {
        return DB::transaction(function () use ($user, $rewardItemId, $quantity) {
            $item = RewardItem::whereKey($rewardItemId)->lockForUpdate()->firstOrFail();
            $owner = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if (! $item->is_active) {
                throw ValidationException::withMessages(['reward_item_id' => 'Hadiah ini sedang tidak tersedia.']);
            }
            if ($item->stock < $quantity) {
                throw ValidationException::withMessages(['quantity' => "Stok tidak cukup (tersisa {$item->stock})."]);
            }

            $total = $item->points_cost * $quantity;

            if ($owner->points_balance < $total) {
                $kurang = $total - $owner->points_balance;
                throw ValidationException::withMessages(['quantity' => "Poin Anda kurang {$kurang} poin untuk penukaran ini."]);
            }

            $owner->decrement('points_balance', $total);
            $item->decrement('stock', $quantity);

            return self::create([
                'code' => self::generateCode(),
                'user_id' => $owner->id,
                'reward_item_id' => $item->id,
                'quantity' => $quantity,
                'points_spent' => $total,
                'status' => self::STATUS_PENDING,
            ]);
        });
    }

    private static function generateCode(): string
    {
        do {
            $code = 'TP-'.strtoupper(Str::random(6));
        } while (self::where('code', $code)->exists());

        return $code;
    }
}
