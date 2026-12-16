<?php

namespace App\Http\Controllers;

use App\Models\Deposit;     
use App\Models\Redemption;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $stats = [
                'warga' => User::where('role', 'warga')->count(),
                'pending_deposits' => Deposit::where('status', Deposit::STATUS_PENDING)->count(),
                'pending_redemptions' => Redemption::where('status', Redemption::STATUS_PENDING)->count(),
                'total_kg' => (float) Deposit::where('status', Deposit::STATUS_VERIFIED)->sum('verified_weight_kg'),
                'total_value' => (int) Deposit::where('status', Deposit::STATUS_VERIFIED)->sum('estimated_value'),
                'points_issued' => (int) Deposit::where('status', Deposit::STATUS_VERIFIED)->sum('points_earned'),
            ];
            $recent = Deposit::with(['user', 'category'])->latest()->limit(6)->get();

            return view('dashboard', compact('stats', 'recent'));
        }

        $stats = [
            'total_kg' => (float) $user->deposits()->where('status', Deposit::STATUS_VERIFIED)->sum('verified_weight_kg'),
            'total_value' => (int) $user->deposits()->where('status', Deposit::STATUS_VERIFIED)->sum('estimated_value'),
            'pending_deposits' => $user->deposits()->where('status', Deposit::STATUS_PENDING)->count(),
            'redemptions' => $user->redemptions()->where('status', '!=', Redemption::STATUS_CANCELLED)->count(),
        ];
        $recent = $user->deposits()->with('category')->latest()->limit(6)->get();

        return view('dashboard', compact('stats', 'recent'));
    }
}
