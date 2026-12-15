@extends('layouts.app')
@section('title', 'Penukaran Poin')
@section('content')
<div class="head"><div><h1>Penukaran Poin</h1><p>Serahkan barang atau batalkan (poin & stok otomatis dikembalikan).</p></div></div>
<form method="GET" class="row" style="margin-bottom:1rem">
    <input name="q" value="{{ request('q') }}" placeholder="Cari kode / nama warga" style="max-width:260px">
    <select name="status" style="max-width:180px"><option value="">Semua status</option>
        @foreach(['pending'=>'Menunggu','completed'=>'Selesai','cancelled'=>'Dibatalkan'] as $k=>$v)<option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>@endforeach</select>
    <button class="btn alt">Filter</button>
</form>
<div class="card tablewrap"><table>
    <tr><th>Kode</th><th>Warga</th><th>Hadiah</th><th>Poin</th><th>Status</th><th></th></tr>
    @forelse($redemptions as $r)
    <tr><td class="mono"><b>{{ $r->code }}</b></td><td>{{ $r->user->name }}</td><td>{{ $r->item->name }} ×{{ $r->quantity }}</td><td>{{ number_format($r->points_spent, 0, ',', '.') }}</td>
        <td>@include('partials.badge', ['status' => $r->status])@if($r->notes)<div class="muted">{{ $r->notes }}</div>@endif</td>
        <td class="right">
        @if($r->isPending())
            <form class="inline" method="POST" action="{{ route('admin.redemptions.complete', $r) }}">@csrf<button class="btn sm">Selesai</button></form>
            <form class="inline" method="POST" action="{{ route('admin.redemptions.cancel', $r) }}">@csrf
                <input name="reason" placeholder="Alasan batal" required><button class="btn danger sm">Batalkan</button></form>
        @endif</td></tr>
    @empty <tr><td colspan="6" class="muted">Belum ada penukaran.</td></tr> @endforelse
</table></div>
<div class="pager">{{ $redemptions->links() }}</div>
@endsection
