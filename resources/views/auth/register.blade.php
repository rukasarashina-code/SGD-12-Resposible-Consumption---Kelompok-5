@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="card">
    <h1>Daftar Warga</h1>
    <form method="POST" action="{{ route('register') }}">@csrf
        <label>Nama lengkap</label><input name="name" value="{{ old('name') }}" required>
        <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
        <label>No. HP</label><input name="phone" value="{{ old('phone') }}">
        <label>Alamat</label><textarea name="address" rows="2">{{ old('address') }}</textarea>
        <label>Kata sandi</label><input type="password" name="password" required>
        <label>Ulangi kata sandi</label><input type="password" name="password_confirmation" required>
        <p><button class="btn" style="width:100%">Buat akun</button></p>
    </form>
    <p class="muted">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
