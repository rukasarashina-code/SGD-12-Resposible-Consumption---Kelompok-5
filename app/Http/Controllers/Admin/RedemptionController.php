<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redemption;
use Illuminate\Http\Request;

class RedemptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Redemption::with(['user', 'item'])->latest();

        if (in_array($request->query('status'), [Redemption::STATUS_PENDING, Redemption::STATUS_COMPLETED, Redemption::STATUS_CANCELLED], true)) {
            $query->where('status', $request->query('status'));
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($q) => $q->where('code', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")));
        }

        return view('admin.redemptions.index', ['redemptions' => $query->paginate(10)->withQueryString()]);
    }

    public function complete(Request $request, Redemption $redemption)
    {
        $redemption->complete($request->user());

        return back()->with('success', "Penukaran {$redemption->code} ditandai selesai.");
    }

    public function cancel(Request $request, Redemption $redemption)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:300']]);

        $redemption->cancel($request->user(), $data['reason']);

        return back()->with('success', "Penukaran {$redemption->code} dibatalkan. Poin dikembalikan & stok dipulihkan.");
    }
}
