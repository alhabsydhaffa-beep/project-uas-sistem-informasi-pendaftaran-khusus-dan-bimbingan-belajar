<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Bimbel</title>
    <style>
        *,*::before,*::after{box-sizing:border-box}
        body{font-family:Arial,sans-serif;margin:24px;color:#222}
        table{border-collapse:collapse;width:100%;margin-top:12px}
        th,td{border:1px solid #ccc;padding:8px;text-align:left;vertical-align:top}
        th{background:#f0f0f0}
        .btn{padding:6px 12px;border:0;border-radius:4px;color:#fff;text-decoration:none;cursor:pointer;font-size:14px;display:inline-block}
        .biru{background:#0b5ed7}.hijau{background:#198754}.merah{background:#dc3545}
        .err{background:#f8d7da;padding:10px;border-radius:4px;margin:10px 0}
        .ok{background:#d1e7dd;padding:10px;border-radius:4px;margin:10px 0}
        label{display:block;margin-top:10px;font-weight:bold}
        input,select,textarea{padding:6px;width:320px;max-width:100%}

        /* Menu atas */
        .menu{display:flex;align-items:center;gap:4px;flex-wrap:wrap;padding-bottom:14px;border-bottom:1px solid #e1e5ea}
        .menu a.item{text-decoration:none;color:#374151;font-weight:600;font-size:14px;padding:8px 12px;border-radius:8px}
        .menu a.item:hover{background:#f1f4f8}
        .menu a.item.aktif{background:#e7f0ff;color:#0b5ed7}
        .menu .pengguna{margin-left:auto;margin-right:10px;font-size:14px;color:#555}
        .menu form{margin:0}
    </style>
</head>
<body>
    @php
        $aktif = fn (string $pola) => request()->routeIs($pola) ? 'aktif' : '';
    @endphp

    <nav class="menu">
        <a class="item {{ $aktif('dashboard.*') }}" href="{{ route('dashboard.index') }}">Dashboard</a>
        <a class="item {{ $aktif('siswa.*') }}" href="{{ route('siswa.index') }}">Siswa</a>
        <a class="item {{ $aktif('kursus.*') }}" href="{{ route('kursus.index') }}">Kursus</a>
        <a class="item {{ $aktif('pengajar.*') }}" href="{{ route('pengajar.index') }}">Pengajar</a>
        <a class="item {{ $aktif('jadwal.*') }}" href="{{ route('jadwal.index') }}">Jadwal</a>
        <a class="item {{ $aktif('pendaftaran.*') }}" href="{{ route('pendaftaran.index') }}">Pendaftaran</a>

        <span class="pengguna">{{ auth()->user()->name }}</span>
        <form method="post" action="{{ route('logout') }}">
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

    @yield('isi')
</body>
</html>
