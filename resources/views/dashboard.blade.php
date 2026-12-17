@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php $admin = auth()->user()->isAdmin(); $rp = fn($n) => 'Rp '.number_format($n, 0, ',', '.'); @endphp
<div class="head"><div><h1>Halo, {{ auth()->user()->name }}</h1><p>{{ $admin ? 'Ringkasan operasional bank sampah.' : 'Ringkasan tabungan sampah Anda.' }}</p></div>
    @unless($admin)<a class="btn amber" href="{{ route('deposits.create') }}">+ Setor Sampah</a>@endunless</div>

<div class="grid g3">
@if($admin)
    <div class="card stat"><small>Warga terdaftar</small><b>{{ $stats['warga'] }}</b></div>
    <div class="card stat"><small>Setoran menunggu</small><b>{{ $stats['pending_deposits'] }}</b></div>
    <div class="card stat"><small>Penukaran menunggu</small><b>{{ $stats['pending_redemptions'] }}</b></div>
    <div class="card stat"><small>Sampah terkumpul</small><b>{{ number_format($stats['total_kg'], 1, ',', '.') }} kg</b></div>
    <div class="card stat"><small>Nilai ekonomi sampah</small><b>{{ $rp($stats['total_value']) }}</b></div>
    <div class="card stat"><small>Poin diterbitkan</small><b>{{ number_format($stats['points_issued'], 0, ',', '.') }}</b></div>
@else
    <div class="card passbook stat"><small>Saldo poin</small><b>{{ number_format(auth()->user()->points_balance, 0, ',', '.') }}</b></div>
    <div class="card stat"><small>Sampah disetor</small><b>{{ number_format($stats['total_kg'], 1, ',', '.') }} kg</b></div>
    <div class="card stat"><small>Nilai ekonomi</small><b>{{ $rp($stats['total_value']) }}</b></div>
    <div class="card stat"><small>Setoran menunggu</small><b>{{ $stats['pending_deposits'] }}</b></div>
    <div class="card stat"><small>Penukaran</small><b>{{ $stats['redemptions'] }}</b></div>
@endif
</div>

<h2 style="margin-top:1.8rem">Setoran terbaru</h2>
<div class="card tablewrap"><table>
    <tr>@if($admin)<th>Warga</th>@endif<th>Kategori</th><th>Berat</th><th>Poin</th><th>Status</th><th></th></tr>
    @forelse($recent as $d)
    <tr>@if($admin)<td>{{ $d->user->name }}</td>@endif
        <td>{{ $d->category->name }}</td><td>{{ $d->verified_weight_kg ?? $d->weight_kg }} kg</td>
        <td>{{ $d->points_earned }}</td><td>@include('partials.badge', ['status' => $d->status])</td>
        <td class="right"><a href="{{ route('deposits.show', $d) }}">Detail</a></td></tr>
    @empty <tr><td colspan="6" class="muted">Belum ada setoran.</td></tr> @endforelse
</table></div>
@endsection
