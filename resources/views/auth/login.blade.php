<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Bimbel</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;
             font-family:Arial,sans-serif;background:#eef2f7;color:#222}
        .kartu{width:100%;max-width:380px;background:#fff;padding:32px 28px;border-radius:10px;
               box-shadow:0 4px 18px rgba(0,0,0,.1);margin:16px}
        h1{margin:0 0 4px;font-size:22px}
        .sub{margin:0 0 20px;color:#666;font-size:14px}
        label{display:block;margin:14px 0 6px;font-weight:bold;font-size:14px}
        input[type=email],input[type=password],input[type=text]{width:100%;padding:10px;border:1px solid #bbb;border-radius:6px;font-size:15px}
        input:focus{outline:2px solid #0b5ed7;border-color:#0b5ed7}
        .baris{position:relative}
        .baris input{padding-right:44px}
        .ingat{display:flex;align-items:center;gap:6px;margin:14px 0;font-weight:normal;font-size:14px}
        button.masuk{width:100%;padding:11px;border:0;border-radius:6px;background:#0b5ed7;color:#fff;font-size:15px;cursor:pointer}
        button.masuk:hover{background:#0a4fb5}
        .lihat{position:absolute;top:50%;right:6px;transform:translateY(-50%);width:34px;height:34px;
               display:flex;align-items:center;justify-content:center;padding:0;border:0;background:transparent;
               border-radius:6px;cursor:pointer;color:#666}
        .lihat:hover{color:#0b5ed7;background:#eef2f7}
        .lihat svg{width:20px;height:20px}
        .lihat .tutup{display:none}
        .lihat.aktif .buka{display:none}
        .lihat.aktif .tutup{display:block}
        .err{background:#f8d7da;color:#842029;padding:10px;border-radius:6px;margin-bottom:14px;font-size:14px}
        .ok{background:#d1e7dd;color:#0f5132;padding:10px;border-radius:6px;margin-bottom:14px;font-size:14px}
    </style>
</head>
<body>
    <div class="kartu">
        <h1>Login</h1>
        <p class="sub">Silakan masuk untuk mengelola data bimbel.</p>

        @if (session('success'))
            <div class="ok">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="err">
                @foreach ($errors->all() as $pesan)
                    <div>{{ $pesan }}</div>
                @endforeach
            </div>
        @endif

        <form method="post" action="{{ route('login.proses') }}">
            @csrf

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   autocomplete="username" required autofocus>

            <label for="password">Password</label>
            <div class="baris">
                <input type="password" id="password" name="password" autocomplete="current-password" required>
                <button type="button" class="lihat" id="toggle" aria-label="Tampilkan password" title="Tampilkan password">
                    <!-- mata terbuka: password tersembunyi, klik untuk menampilkan -->
                    <svg class="buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>
                    </svg>
                    <!-- mata dicoret: password tampil, klik untuk menyembunyikan -->
                    <svg class="tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19C5 19 1 12 1 12a18.5 18.5 0 0 1 5.06-5.94"/>
                        <path d="M9.9 4.24A9.1 9.1 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                        <path d="M14.12 14.12A3 3 0 1 1 9.88 9.88"/><line x1="1" y1="1" x2="23" y2="23"/>
                    </svg>
                </button>
            </div>

            <label class="ingat">
                <input type="checkbox" name="ingat" value="1"> Ingat saya
            </label>

            <button type="submit" class="masuk">Masuk</button>
        </form>
    </div>

    <script>
        // Tombol tampil/sembunyikan password
        const input = document.getElementById('password');
        const tombol = document.getElementById('toggle');
        tombol.addEventListener('click', () => {
            const tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            tombol.classList.toggle('aktif', tampil);
            const label = tampil ? 'Sembunyikan password' : 'Tampilkan password';
            tombol.setAttribute('aria-label', label);
            tombol.title = label;
        });
    </script>
</body>
</html>
