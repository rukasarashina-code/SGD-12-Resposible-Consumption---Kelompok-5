@extends('layouts.app')

@section('title', 'Daftar Reward')

@section('content')
    <div class="top">
        <h1>Daftar Reward</h1>
        <a href="{{ route('reward-items.create') }}" class="btn">+ Tambah Reward</a>
    </div>

    <div class="card scroll">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Poin</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rewardItems as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ number_format($item->points_cost) }}</td>
                        <td>{{ $item->stock }}</td>
                        <td>
                            <span class="badge {{ $item->is_active ? 'on' : '' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="{{ route('reward-items.show', $item) }}">Lihat</a>
                                <a class="btn secondary" href="{{ route('reward-items.edit', $item) }}">Edit</a>
                                <form method="POST" action="{{ route('reward-items.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus reward ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">Belum ada reward.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px">
        {{ $rewardItems->links() }}
    </div>
@endsection
