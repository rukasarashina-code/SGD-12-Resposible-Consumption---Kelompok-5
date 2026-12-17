@extends('layouts.app')
@section('title', 'Tukar Poin')
@section('content')
@php $balance = auth()->user()->points_balance; @endphp
<div class="head"><div><h1>Tukar Poin</h1><p>Saldo Anda: <b>{{ number_format($balance, 0, ',', '.') }} poin</b></p></div></div>
<div class="grid g3">
@forelse($items as $i)
    @php $can = $i->isAvailable() && $balance >= $i->points_cost; @endphp
    <div class="card reward {{ $i->stock < 1 ? 'off' : '' }}">
        @if($i->image_url)<img src="{{ $i->image_url }}" alt="{{ $i->name }}" style="width:100%;height:130px;object-fit:cover;border-radius:10px">@endif
        <h2>{{ $i->name }}</h2><div class="muted">{{ $i->description }}</div>
        <div class="cost">{{ number_format($i->points_cost, 0, ',', '.') }} poin</div>
        <small class="muted">{{ $i->stock > 0 ? 'Stok: '.$i->stock : 'Stok habis' }}</small>
        @if($i->isAvailable())
        <form method="POST" action="{{ route('redemptions.store') }}" class="row" style="margin-top:.4rem">@csrf
            <input type="hidden" name="reward_item_id" value="{{ $i->id }}">
            <input type="number" name="quantity" value="1" min="1" max="{{ min(10, $i->stock) }}" style="width:70px">
            <button class="btn sm {{ $can ? '' : 'alt' }}">Tukar</button>
        </form>
        @if(! $can)<small class="muted">Poin belum cukup untuk 1 unit.</small>@endif
        @endif
    </div>
@empty <p class="muted">Belum ada hadiah.</p> @endforelse
</div>
@endsection
