@extends('layouts.app')
@section('title', 'Ubah Kategori')
@section('content')
<div class="head"><h1>Ubah Kategori Sampah</h1></div>
<div class="card" style="max-width:640px"><form method="POST" action="{{ route('admin.waste-categories.update', $category) }}">@csrf @method('PUT') @include('waste-categories._form')</form></div>
@endsection
