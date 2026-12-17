@extends('layouts.app')
@section('title', 'Tambah Hadiah')
@section('content')
<div class="head"><h1>Tambah Hadiah</h1></div>
<div class="card" style="max-width:640px"><form method="POST" action="{{ route('admin.reward-items.store') }}">@csrf @include('reward-items._form')</form></div>
@endsection
