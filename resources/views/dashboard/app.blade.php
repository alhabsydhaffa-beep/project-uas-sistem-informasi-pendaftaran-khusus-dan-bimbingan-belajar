<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Bimbel</title>
    <style>
        body{font-family:Arial,sans-serif;margin:24px;color:#222}
        nav a{margin-right:14px;text-decoration:none;color:#0b5ed7;font-weight:bold}
        table{border-collapse:collapse;width:100%;margin-top:12px}
        th,td{border:1px solid #ccc;padding:8px;text-align:left;vertical-align:top}
        th{background:#f0f0f0}
        .btn{padding:6px 12px;border:0;border-radius:4px;color:#fff;text-decoration:none;cursor:pointer;font-size:14px;display:inline-block}
        .biru{background:#0b5ed7}.hijau{background:#198754}.merah{background:#dc3545}
        .err{background:#f8d7da;padding:10px;border-radius:4px;margin:10px 0}
        .err ul{margin:0;padding-left:18px}
        .ok{background:#d1e7dd;padding:10px;border-radius:4px;margin:10px 0}
        label{display:block;margin-top:10px;font-weight:bold}
        input,select,textarea{padding:6px;width:320px;max-width:100%}
    </style>
</head>
<body>
    <nav style="display:flex;align-items:center;gap:14px;flex-wrap:wrap">
        <a href="{{ route('dashboard.index') }}">Dashboard</a>
        <a href="{{ route('siswa.index') }}">Data Siswa</a>
        <a href="{{ route('pendaftaran.index') }}">Data Pendaftaran</a>
        <span style="margin-left:auto">{{ auth()->user()->name }}</span>
        <form method="post" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button class="btn merah" type="submit">Logout</button>
        </form>
    </nav>
 
    <h2>@yield('judul')</h2>
 
    @if (session('success'))
        <div class="ok">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="err">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="err">
            <ul>
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif
 
    @yield('isi')
</body>
</html>