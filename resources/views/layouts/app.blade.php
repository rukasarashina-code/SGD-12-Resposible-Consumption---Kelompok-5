<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Reward Items') - {{ config('app.name', 'Laravel') }}</title>
    <style>
        :root { --bg:#f5f7f5; --card:#fff; --text:#1d2b21; --muted:#5f6f64; --brand:#2e7d32; --danger:#c62828; --line:#dfe6e0; }
        @media (prefers-color-scheme: dark) {
            :root { --bg:#121a14; --card:#1b261e; --text:#e8f0ea; --muted:#9db0a2; --brand:#66bb6a; --danger:#ef5350; --line:#2c3b30; }
        }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, sans-serif; background:var(--bg); color:var(--text); }
        .wrap { max-width: 960px; margin: 0 auto; padding: 24px 16px; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:10px; padding:20px; }
        h1 { margin:0 0 16px; font-size:1.5rem; }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:10px 8px; border-bottom:1px solid var(--line); }
        .btn { display:inline-block; padding:8px 14px; border-radius:8px; border:1px solid var(--brand); background:var(--brand); color:#fff; text-decoration:none; cursor:pointer; font-size:.9rem; }
        .btn.secondary { background:transparent; color:var(--brand); }
        .btn.danger { background:var(--danger); border-color:var(--danger); }
        .actions { display:flex; gap:6px; flex-wrap:wrap; }
        .actions form { margin:0; }
        .flash { padding:10px 14px; border-radius:8px; background:#e8f5e9; color:#1b5e20; margin-bottom:16px; }
        .errors { padding:10px 14px; border-radius:8px; background:#ffebee; color:#b71c1c; margin-bottom:16px; }
        .field { margin-bottom:14px; }
        label { display:block; margin-bottom:4px; font-weight:600; }
        input[type=text], input[type=number], input[type=url], textarea { width:100%; padding:8px 10px; border:1px solid var(--line); border-radius:8px; background:var(--bg); color:var(--text); font:inherit; }
        .badge { padding:2px 8px; border-radius:999px; font-size:.8rem; background:var(--line); }
        .badge.on { background:#c8e6c9; color:#1b5e20; }
        .muted { color:var(--muted); }
        .top { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; gap:8px; flex-wrap:wrap; }
        .scroll { overflow-x:auto; }
    </style>
</head>
<body>
<div class="wrap">
    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="errors">
            <ul style="margin:0;padding-left:18px">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>
