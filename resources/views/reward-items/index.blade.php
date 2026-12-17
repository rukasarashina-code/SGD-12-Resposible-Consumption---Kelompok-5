@extends('layouts.app')
@section('title', 'Katalog Hadiah')
@section('content')
<div class="head"><div><h1>Katalog Hadiah</h1><p>Kelola sembako dan stok yang dapat ditukar dengan poin.</p></div>
    <a class="btn" href="{{ route('admin.reward-items.create') }}">+ Hadiah</a></div>
<div class="card tablewrap"><table>
    <tr><th>Hadiah</th><th>Biaya poin</th><th>Stok</th><th>Status</th><th>Ditukar</th><th></th></tr>
    @forelse($items as $i)
    <tr><td><b>{{ $i->name }}</b><div class="muted">{{ $i->description }}</div></td><td>{{ number_format($i->points_cost, 0, ',', '.') }}</td>
        <td>{{ $i->stock }}</td><td><span class="badge {{ $i->is_active ? 'b-verified' : 'b-cancelled' }}">{{ $i->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
        <td>{{ $i->redemptions_count }}×</td>
        <td class="right row"><a class="btn alt sm" href="{{ route('admin.reward-items.edit', $i) }}">Ubah</a>
        <form method="POST" action="{{ route('admin.reward-items.destroy', $i) }}" onsubmit="return confirm('Hapus hadiah ini?')">@csrf @method('DELETE')<button class="btn danger sm">Hapus</button></form></td></tr>
    @empty <tr><td colspan="6" class="muted">Belum ada hadiah.</td></tr> @endforelse
</table></div>
<div class="pager">{{ $items->links() }}</div>
@endsection
