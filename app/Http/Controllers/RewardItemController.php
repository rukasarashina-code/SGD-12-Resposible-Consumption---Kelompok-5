<?php

namespace App\Http\Controllers;

use App\Models\RewardItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RewardItemController extends Controller
{
    public function index(): View
    {
        $rewardItems = RewardItem::query()->latest()->paginate(10);

        return view('reward_items.index', compact('rewardItems'));
    }

    public function create(): View
    {
        return view('reward_items.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        RewardItem::create($data);

        return redirect()
            ->route('reward-items.index')
            ->with('success', 'Reward berhasil ditambahkan.');
    }

    public function show(RewardItem $rewardItem): View
    {
        return view('reward_items.show', compact('rewardItem'));
    }

    public function edit(RewardItem $rewardItem): View
    {
        return view('reward_items.edit', compact('rewardItem'));
    }

    public function update(Request $request, RewardItem $rewardItem): RedirectResponse
    {
        $rewardItem->update($this->validated($request));

        return redirect()
            ->route('reward-items.show', $rewardItem)
            ->with('success', 'Reward berhasil diperbarui.');
    }

    public function destroy(RewardItem $rewardItem): RedirectResponse
    {
        $rewardItem->delete();

        return redirect()
            ->route('reward-items.index')
            ->with('success', 'Reward berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'points_cost' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Checkbox yang tidak dicentang tidak dikirim browser.
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
