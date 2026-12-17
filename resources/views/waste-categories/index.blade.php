@extends('layouts.app')
@section('title', 'Kategori Sampah')
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="head"><div><h1>{{ $admin ? 'Kategori Sampah' : 'Harga & Poin Sampah' }}</h1><p>Nilai ekonomi dan poin per kilogram sampah anorganik terpilah.</p></div>
    @if($admin)<a class="btn" href="{{ route('admin.waste-categories.create') }}">+ Kategori</a>@endif</div>
<div class="card tablewrap"><table>
    <tr><th>Kategori</th><th>Harga / kg</th><th>Poin / kg</th>@if($admin)<th>Status</th><th>Dipakai</th><th></th>@endif</tr>
    @forelse($categories as $c)
    <tr><td><b>{{ $c->name }}</b><div class="muted">{{ $c->description }}</div></td>
        <td>Rp {{ number_format($c->price_per_kg, 0, ',', '.') }}</td><td>{{ $c->points_per_kg }}</td>
        @if($admin)
        <td><span class="badge {{ $c->is_active ? 'b-verified' : 'b-cancelled' }}">{{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
        <td>{{ $c->deposits_count }}×</td>
        <td class="right row"><a class="btn alt sm" href="{{ route('admin.waste-categories.edit', $c) }}">Ubah</a>
            <form method="POST" action="{{ route('admin.waste-categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn danger sm">Hapus</button></form></td>
        @endif
    </tr>
    @empty <tr><td colspan="6" class="muted">Belum ada kategori.</td></tr> @endforelse
</table></div>
<div class="pager">{{ $categories->links() }}</div>
@endsection
