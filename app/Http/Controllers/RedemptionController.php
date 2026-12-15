<?php

namespace App\Http\Controllers;

use App\Models\Redemption;
use Illuminate\Http\Request;

class RedemptionController extends Controller
{
    /** Riwayat penukaran milik warga yang sedang login. */
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.redemptions.index');
        }

        $redemptions = auth()->user()->redemptions()->with('item')->latest()->paginate(10);

        return view('redemptions.index', compact('redemptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reward_item_id' => ['required', 'exists:reward_items,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $redemption = Redemption::place($request->user(), (int) $data['reward_item_id'], (int) $data['quantity']);

        return redirect()->route('redemptions.index')
            ->with('success', "Penukaran berhasil! Tunjukkan kode {$redemption->code} ke petugas untuk mengambil barang.");
    }
}
