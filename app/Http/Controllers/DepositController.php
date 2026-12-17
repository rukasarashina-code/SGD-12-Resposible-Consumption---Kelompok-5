<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\WasteCategory;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Deposit::with(['user', 'category'])->latest();

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if (in_array($request->query('status'), [Deposit::STATUS_PENDING, Deposit::STATUS_VERIFIED, Deposit::STATUS_REJECTED], true)) {
            $query->where('status', $request->query('status'));
        }

        return view('deposits.index', ['deposits' => $query->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('deposits.create', ['categories' => WasteCategory::active()->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'waste_category_id' => ['required', 'exists:waste_categories,id'],
            'weight_kg' => ['required', 'numeric', 'min:0.1', 'max:500'],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        $category = WasteCategory::active()->findOrFail($data['waste_category_id']);

        Deposit::create([
            'user_id' => $request->user()->id,
            'waste_category_id' => $category->id,
            'weight_kg' => $data['weight_kg'],
            // estimasi awal; angka final dihitung ulang saat admin verifikasi
            'estimated_value' => (int) round($data['weight_kg'] * $category->price_per_kg),
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('deposits.index')
            ->with('success', 'Setoran terkirim. Poin masuk setelah diverifikasi petugas.');
    }

    public function show(Deposit $deposit)
    {
        abort_unless(auth()->user()->isAdmin() || $deposit->user_id === auth()->id(), 403);

        return view('deposits.show', ['deposit' => $deposit->load(['user', 'category', 'verifier'])]);
    }

    public function destroy(Deposit $deposit)
    {
        abort_unless($deposit->user_id === auth()->id(), 403);

        if (! $deposit->isPending()) {
            return back()->withErrors(['delete' => 'Hanya setoran berstatus menunggu yang dapat dibatalkan.']);
        }

        $deposit->delete();

        return redirect()->route('deposits.index')->with('success', 'Setoran dibatalkan.');
    }
}
