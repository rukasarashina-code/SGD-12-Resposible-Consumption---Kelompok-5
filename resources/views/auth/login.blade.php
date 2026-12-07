@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="card">
    <h1>Trashpoint</h1><p class="muted">Setor sampah terpilah, kumpulkan poin, tukar sembako.</p>
    <form method="POST" action="{{ route('login') }}">@csrf
        <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>
        <label>Kata sandi</label><input type="password" name="password" required>
        <label class="check"><input type="checkbox" name="remember"> Ingat saya</label>
        <p><button class="btn" style="width:100%">Masuk</button></p>
    </form>
    <p class="muted">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai warga</a></p>
    <p class="muted" style="font-size:.8rem">Demo: admin@trashpoint.test / siti@trashpoint.test — password: <span class="mono">password</span></p>
</div>
@endsection
