@extends('layouts.app')
@section('title', 'Setoran')
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="head"><div><h1>{{ $admin ? 'Verifikasi Setoran' : 'Setoran Saya' }}</h1><p>{{ $admin ? 'Timbang, verifikasi, dan terbitkan poin.' : 'Riwayat setoran sampah Anda.' }}</p></div>
    @unless($admin)<a class="btn amber" href="{{ route('deposits.create') }}">+ Setor Sampah</a>@endunless</div>
<p class="tabs">
    <a class="btn sm alt" href="{{ route('deposits.index') }}">Semua</a>
    @foreach(['pending'=>'Menunggu','verified'=>'Terverifikasi','rejected'=>'Ditolak'] as $k=>$v)<a class="btn sm alt" href="{{ route('deposits.index', ['status'=>$k]) }}">{{ $v }}</a>@endforeach
</p>
<div class="card tablewrap"><table>
    <tr><th>Tanggal</th>@if($admin)<th>Warga</th>@endif<th>Kategori</th><th>Berat</th><th>Nilai</th><th>Poin</th><th>Status</th><th></th></tr>
    @forelse($deposits as $d)
    <tr><td>{{ $d->created_at->format('d M Y') }}</td>@if($admin)<td>{{ $d->user->name }}</td>@endif
        <td>{{ $d->category->name }}</td><td>{{ $d->verified_weight_kg ?? $d->weight_kg }} kg</td>
        <td>Rp {{ number_format($d->estimated_value, 0, ',', '.') }}</td><td>{{ $d->points_earned }}</td>
        <td>@include('partials.badge', ['status' => $d->status])</td>
        <td class="right"><a class="btn alt sm" href="{{ route('deposits.show', $d) }}">{{ $admin && $d->isPending() ? 'Verifikasi' : 'Detail' }}</a></td></tr>
    @empty <tr><td colspan="8" class="muted">Belum ada setoran.</td></tr> @endforelse
</table></div>
<div class="pager">{{ $deposits->links() }}</div>
@endsection
