@extends('layouts.app')

@section('title', 'Edit Reward')

@section('content')
    <h1>Edit Reward</h1>

    <div class="card">
        <form method="POST" action="{{ route('reward-items.update', $rewardItem) }}">
            @csrf
            @method('PUT')
            @include('reward_items._form')

            <div class="actions">
                <button type="submit" class="btn">Perbarui</button>
                <a href="{{ route('reward-items.show', $rewardItem) }}" class="btn secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
