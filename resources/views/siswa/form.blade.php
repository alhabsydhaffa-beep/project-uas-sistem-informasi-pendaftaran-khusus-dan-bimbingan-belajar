@extends('layouts.app')

@section('judul', $siswa->exists ? 'Ubah Siswa' : 'Tambah Siswa')

@section('isi')
    <style>
        .kartu-form{max-width:640px;background:#fff;border:1px solid #e1e5ea;border-radius:12px;padding:24px;
                    box-shadow:0 1px 3px rgba(0,0,0,.05)}
        .kartu-form .kepala{display:flex;align-items:center;gap:12px;margin-bottom:18px;padding-bottom:16px;border-bottom:1px solid #eef1f5}
        .kartu-form .avatar{width:48px;height:48px;border-radius:50%;background:#0b5ed7;color:#fff;display:flex;
                            align-items:center;justify-content:center;font-weight:700;font-size:18px}
        .kartu-form .kepala h3{margin:0;font-size:17px}
        .kartu-form .kepala small{color:#777}
        .kolom{display:grid;gap:16px;grid-template-columns:1fr 1fr}
        .kolom .penuh{grid-column:1 / -1}
        @media (max-width:560px){.kolom{grid-template-columns:1fr}}
        .kartu-form label{margin:0 0 6px;font-size:14px}
        .kartu-form label .wajib{color:#dc3545}
        .kartu-form input,.kartu-form textarea{width:100%;padding:10px 12px;border:1px solid #cfd6df;border-radius:8px;
                                               font-size:14px;font-family:inherit}
        .kartu-form input:focus,.kartu-form textarea:focus{outline:2px solid #0b5ed7;border-color:#0b5ed7}
        .kartu-form .salah{border-color:#dc3545}
        .kartu-form .petunjuk{font-size:12px;color:#888;margin-top:4px}
        .kartu-form .galat{font-size:12px;color:#dc3545;margin-top:4px}
        .tombol{display:flex;gap:10px;margin-top:22px}
        .tombol .btn{padding:10px 18px;border-radius:8px;font-size:14px;font-weight:600}
    </style>

    <div class="kartu-form">
        <div class="kepala">
            <div class="avatar">{{ $siswa->exists ? mb_strtoupper(mb_substr($siswa->nama, 0, 1)) : '+' }}</div>
            <div>
                <h3>{{ $siswa->exists ? $siswa->nama : 'Siswa baru' }}</h3>
                <small>{{ $siswa->exists ? 'Perbarui data siswa di bawah ini.' : 'Lengkapi data siswa di bawah ini.' }}</small>
            </div>
        </div>

        <form method="post" action="{{ $siswa->exists ? route('siswa.update', $siswa) : route('siswa.store') }}">
            @csrf
            @if ($siswa->exists)
                @method('PUT')
            @endif

            <div class="kolom">
                <div class="penuh">
                    <label for="nama">Nama lengkap <span class="wajib">*</span></label>
                    <input type="text" id="nama" name="nama" maxlength="100" required autofocus
                           class="{{ $errors->has('nama') ? 'salah' : '' }}"
                           value="{{ old('nama', $siswa->nama) }}">
                    @error('nama')<div class="galat">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label for="email">Email <span class="wajib">*</span></label>
                    <input type="email" id="email" name="email" maxlength="100" required
                           class="{{ $errors->has('email') ? 'salah' : '' }}"
                           value="{{ old('email', $siswa->email) }}">
                    @error('email')<div class="galat">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label for="telepon">Telepon</label>
                    <input type="text" id="telepon" name="telepon" maxlength="15" inputmode="tel"
                           placeholder="08xxxxxxxxxx"
                           class="{{ $errors->has('telepon') ? 'salah' : '' }}"
                           value="{{ old('telepon', $siswa->telepon) }}">
                    @error('telepon')
                        <div class="galat">{{ $message }}</div>
                    @else
                        <div class="petunjuk">8-15 angka, boleh diawali +</div>
                    @enderror
                </div>

                <div class="penuh">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" maxlength="500"
                              class="{{ $errors->has('alamat') ? 'salah' : '' }}">{{ old('alamat', $siswa->alamat) }}</textarea>
                    @error('alamat')<div class="galat">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="tombol">
                <button class="btn hijau" type="submit">{{ $siswa->exists ? 'Simpan Perubahan' : 'Simpan' }}</button>
                <a class="btn biru" style="background:#6c757d" href="{{ route('siswa.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
