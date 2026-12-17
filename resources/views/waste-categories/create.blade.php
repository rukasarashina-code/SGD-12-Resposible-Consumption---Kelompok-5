@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('content')
<div class="head"><h1>Tambah Kategori Sampah</h1></div>
<div class="card" style="max-width:640px"><form method="POST" action="{{ route('admin.waste-categories.store') }}">@csrf @include('waste-categories._form')</form></div>
@endsection
