<?php

namespace App\Models\Concerns;

use App\Models\Redemption;
use App\Models\RewardItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Logika pemrosesan penukaran oleh admin/petugas (tanggung jawab: Zidane).
 */
trait HandlesRedemptionProcessing
{
    /** Barang sudah diserahkan ke warga. */
    public function complete(User $admin): void
    {
        $this->ensurePending();

        $this->update([
            'status' => Redemption::STATUS_COMPLETED,
            'processed_by' => $admin->id,
            'processed_at' => now(),
        ]);
    }

    /** Batalkan penukaran: poin dikembalikan & stok dipulihkan secara atomik. */
    public function cancel(User $admin, ?string $reason = null): void
    {
        DB::transaction(function () use ($admin, $reason) {
            $fresh = Redemption::whereKey($this->id)->lockForUpdate()->firstOrFail();
            $fresh->ensurePending();

            User::whereKey($fresh->user_id)->lockForUpdate()->firstOrFail()
                ->increment('points_balance', $fresh->points_spent);
            RewardItem::whereKey($fresh->reward_item_id)->lockForUpdate()->firstOrFail()
                ->increment('stock', $fresh->quantity);

            $fresh->update([
                'status' => Redemption::STATUS_CANCELLED,
                'notes' => $reason,
                'processed_by' => $admin->id,
                'processed_at' => now(),
            ]);
        });

        $this->refresh();
    }

    protected function ensurePending(): void
    {
        if ($this->status !== Redemption::STATUS_PENDING) {
            throw ValidationException::withMessages(['status' => 'Penukaran ini sudah diproses sebelumnya.']);
        }
    }
}
