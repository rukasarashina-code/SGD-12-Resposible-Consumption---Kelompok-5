<?php

namespace App\Http\Controllers;

use App\Models\RewardItem;
use Illuminate\Http\Request;

class RewardItemController extends Controller
{
    /** Warga: katalog sembako yang bisa ditukar dengan poin. */
    public function catalog()
    {
        $items = RewardItem::active()->orderByDesc('stock')->orderBy('points_cost')->get();

        return view('reward-items.catalog', compact('items'));
    }

    // ---------- Admin CRUD ----------
    public function index()
    {
        return view('reward-items.index', [
            'items' => RewardItem::withCount('redemptions')->orderBy('name')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('reward-items.create', ['item' => new RewardItem(['is_active' => true, 'stock' => 0])]);
    }

    public function store(Request $request)
    {
        RewardItem::create($this->validated($request));

        return redirect()->route('admin.reward-items.index')->with('success', 'Hadiah berhasil ditambahkan.');
    }

    public function edit(RewardItem $rewardItem)
    {
        return view('reward-items.edit', ['item' => $rewardItem]);
    }

    public function update(Request $request, RewardItem $rewardItem)
    {
        $rewardItem->update($this->validated($request));

        return redirect()->route('admin.reward-items.index')->with('success', 'Hadiah berhasil diperbarui.');
    }

    public function destroy(RewardItem $rewardItem)
    {
        if ($rewardItem->redemptions()->exists()) {
            return back()->withErrors(['delete' => 'Hadiah sudah pernah ditukar. Nonaktifkan saja agar riwayat tetap utuh.']);
        }

        $rewardItem->delete();

        return back()->with('success', 'Hadiah dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'points_cost' => ['required', 'integer', 'min:1', 'max:10000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'image_url' => ['nullable', 'url', 'max:2048'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
