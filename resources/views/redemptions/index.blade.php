@extends('layouts.app')
@section('title', 'Riwayat Penukaran')
@section('content')
<div class="head"><div><h1>Riwayat Penukaran</h1><p>Tunjukkan kode ke petugas untuk mengambil barang.</p></div><a class="btn amber" href="{{ route('catalog') }}">Tukar Poin</a></div>
<div class="card tablewrap"><table>
    <tr><th>Kode</th><th>Hadiah</th><th>Jumlah</th><th>Poin</th><th>Status</th><th>Tanggal</th></tr>
    @forelse($redemptions as $r)
    <tr><td class="mono"><b>{{ $r->code }}</b></td><td>{{ $r->item->name }}</td><td>{{ $r->quantity }}</td><td>{{ number_format($r->points_spent, 0, ',', '.') }}</td>
        <td>@include('partials.badge', ['status' => $r->status])@if($r->notes)<div class="muted">{{ $r->notes }}</div>@endif</td><td>{{ $r->created_at->format('d M Y') }}</td></tr>
    @empty <tr><td colspan="6" class="muted">Belum ada penukaran.</td></tr> @endforelse
</table></div>
<div class="pager">{{ $redemptions->links() }}</div>
@endsection
