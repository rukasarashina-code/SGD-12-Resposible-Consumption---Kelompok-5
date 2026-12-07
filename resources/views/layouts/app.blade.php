<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Trashpoint') · Trashpoint</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/trashpoint.css') }}">
</head>
<body>
@auth
    @php $admin = auth()->user()->isAdmin(); @endphp
    <aside class="side">
        <div class="brand"><i></i> Trashpoint</div>
        <a class="nav {{ request()->routeIs('dashboard') ? 'on' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
        <a class="nav {{ request()->routeIs('deposits.*') ? 'on' : '' }}" href="{{ route('deposits.index') }}">{{ $admin ? 'Verifikasi Setoran' : 'Setoran Saya' }}</a>
        <a class="nav {{ request()->routeIs('waste-categories.*', 'admin.waste-categories.*') ? 'on' : '' }}" href="{{ route('waste-categories.index') }}">{{ $admin ? 'Kategori Sampah' : 'Harga Sampah' }}</a>
        @if($admin)
            <a class="nav {{ request()->routeIs('admin.reward-items.*') ? 'on' : '' }}" href="{{ route('admin.reward-items.index') }}">Katalog Hadiah</a>
            <a class="nav {{ request()->routeIs('admin.redemptions.*') ? 'on' : '' }}" href="{{ route('admin.redemptions.index') }}">Penukaran Poin</a>
        @else
            <a class="nav {{ request()->routeIs('catalog') ? 'on' : '' }}" href="{{ route('catalog') }}">Tukar Poin</a>
            <a class="nav {{ request()->routeIs('redemptions.*') ? 'on' : '' }}" href="{{ route('redemptions.index') }}">Riwayat Penukaran</a>
        @endif
        <div class="who"><b>{{ auth()->user()->name }}</b>{{ $admin ? 'Admin' : number_format(auth()->user()->points_balance, 0, ',', '.').' poin' }}
            <form method="POST" action="{{ route('logout') }}" style="margin-top:.6rem">@csrf<button class="btn alt sm" style="color:#fff;border-color:#3a5c44">Keluar</button></form>
        </div>
    </aside>
    <main class="main">
        @include('partials.flash')
        @yield('content')
    </main>
@else
    <main class="auth">@include('partials.flash') @yield('content')</main>
@endauth
</body>
</html>
