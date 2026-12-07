@extends('layouts.app')
@section('title', 'Detail Setoran')
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="head"><div><h1>Setoran #{{ $deposit->id }}</h1><p>{{ $deposit->created_at->format('d M Y H:i') }} · {{ $deposit->user->name }}</p></div>@include('partials.badge', ['status' => $deposit->status])</div>
<div class="grid g2">
<div class="card">
    <h2>{{ $deposit->category->name }}</h2>
    <p>Berat klaim: <b>{{ $deposit->weight_kg }} kg</b><br>
    Berat timbang: <b>{{ $deposit->verified_weight_kg ? $deposit->verified_weight_kg.' kg' : '—' }}</b><br>
    Nilai ekonomi: <b>Rp {{ number_format($deposit->estimated_value, 0, ',', '.') }}</b><br>
    Poin diperoleh: <b>{{ $deposit->points_earned }}</b></p>
    @if($deposit->notes)<p class="muted">Catatan: {{ $deposit->notes }}</p>@endif
    @if($deposit->verifier)<p class="muted">Diproses oleh {{ $deposit->verifier->name }} · {{ $deposit->verified_at?->format('d M Y H:i') }}</p>@endif
    @if(! $admin && $deposit->isPending() && $deposit->user_id === auth()->id())
    <form method="POST" action="{{ route('deposits.destroy', $deposit) }}" onsubmit="return confirm('Batalkan setoran?')">@csrf @method('DELETE')<button class="btn danger sm">Batalkan setoran</button></form>@endif
    <p><a href="{{ route('deposits.index') }}">← Kembali</a></p>
</div>
@if($admin && $deposit->isPending())
<div class="card">
    <h2>Verifikasi</h2>
    <form method="POST" action="{{ route('admin.deposits.verify', $deposit) }}">@csrf
        <label>Berat hasil timbang (kg)</label><input type="number" step="0.01" min="0.1" name="verified_weight_kg" value="{{ old('verified_weight_kg', $deposit->weight_kg) }}" required>
        <p class="muted">Poin = berat × {{ $deposit->category->points_per_kg }} poin/kg (dibulatkan ke bawah).</p>
        <button class="btn">Verifikasi & Terbitkan Poin</button>
    </form>
    <hr style="border:0;border-top:1px solid var(--line);margin:1.2rem 0">
    <form method="POST" action="{{ route('admin.deposits.reject', $deposit) }}">@csrf
        <label>Alasan penolakan</label><input name="reason" required><p><button class="btn danger sm">Tolak</button></p>
    </form>
</div>
@endif
</div>
@endsection
