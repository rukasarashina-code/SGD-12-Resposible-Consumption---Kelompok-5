@extends('layouts.app')

@section('title', 'Tambah Reward')

@section('content')
    <h1>Tambah Reward</h1>

    <div class="card">
        <form method="POST" action="{{ route('reward-items.store') }}">
            @csrf
            @include('reward_items._form')

            <div class="actions">
                <button type="submit" class="btn">Simpan</button>
                <a href="{{ route('reward-items.index') }}" class="btn secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
