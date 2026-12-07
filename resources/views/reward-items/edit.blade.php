@extends('layouts.app')
@section('title', 'Ubah Hadiah')
@section('content')
<div class="head"><h1>Ubah Hadiah</h1></div>
<div class="card" style="max-width:640px"><form method="POST" action="{{ route('admin.reward-items.update', $item) }}">@csrf @method('PUT') @include('reward-items._form')</form></div>
@endsection
