<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use Illuminate\Http\Request;

class DepositVerificationController extends Controller
{
    public function verify(Request $request, Deposit $deposit)
    {
        $data = $request->validate([
            'verified_weight_kg' => ['required', 'numeric', 'min:0.1', 'max:500'],
        ]);

        $deposit->verify($request->user(), (float) $data['verified_weight_kg']);

        return redirect()->route('deposits.show', $deposit)
            ->with('success', "Setoran terverifikasi. {$deposit->points_earned} poin ditambahkan ke saldo warga.");
    }

    public function reject(Request $request, Deposit $deposit)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:300']]);

        $deposit->reject($request->user(), $data['reason']);

        return redirect()->route('deposits.show', $deposit)->with('success', 'Setoran ditolak.');
    }
}
