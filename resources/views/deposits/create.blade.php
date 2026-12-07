@extends('layouts.app')
@section('title', 'Setor Sampah')
@section('content')
<div class="head"><div><h1>Setor Sampah</h1><p>Poin dihitung ulang dari berat hasil timbang petugas.</p></div></div>
<div class="card" style="max-width:640px">
<form method="POST" action="{{ route('deposits.store') }}">@csrf
    <label>Kategori sampah</label>
    <select name="waste_category_id" required>
        <option value="">— pilih —</option>
        @foreach($categories as $c)
        <option value="{{ $c->id }}" @selected(old('waste_category_id') == $c->id)>{{ $c->name }} — Rp {{ number_format($c->price_per_kg, 0, ',', '.') }}/kg · {{ $c->points_per_kg }} poin/kg</option>
        @endforeach
    </select>
    <label>Perkiraan berat (kg)</label><input type="number" step="0.1" min="0.1" max="500" name="weight_kg" value="{{ old('weight_kg') }}" required>
    <label>Catatan (opsional)</label><textarea name="notes" rows="2">{{ old('notes') }}</textarea>
    <p><button class="btn">Kirim Setoran</button> <a class="btn alt" href="{{ route('deposits.index') }}">Batal</a></p>
</form></div>
@endsection
