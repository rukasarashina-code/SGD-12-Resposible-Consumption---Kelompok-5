@extends('layouts.app')

@section('title', $rewardItem->name)

@section('content')
    <div class="top">
        <h1>{{ $rewardItem->name }}</h1>
        <div class="actions">
            <a href="{{ route('reward-items.edit', $rewardItem) }}" class="btn">Edit</a>
            <a href="{{ route('reward-items.index') }}" class="btn secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        @if ($rewardItem->image_url)
            <img src="{{ $rewardItem->image_url }}" alt="{{ $rewardItem->name }}"
                 style="max-width:100%;max-height:240px;border-radius:8px;margin-bottom:16px">
        @endif

        <p>{{ $rewardItem->description ?: 'Tidak ada deskripsi.' }}</p>

        <p><strong>Biaya Poin:</strong> {{ number_format($rewardItem->points_cost) }}</p>
        <p><strong>Stok:</strong> {{ $rewardItem->stock }}</p>
        <p>
            <strong>Status:</strong>
            <span class="badge {{ $rewardItem->is_active ? 'on' : '' }}">
                {{ $rewardItem->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </p>
    </div>
@endsection
