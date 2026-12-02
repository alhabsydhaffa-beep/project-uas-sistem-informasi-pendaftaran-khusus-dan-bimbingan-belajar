@extends('layouts.app')

@section('judul', $pengajar->exists ? 'Ubah Pengajar' : 'Tambah Pengajar')

@section('isi')
    @include('partials.gaya-form')

    <div class="kartu-form">
        <div class="kepala">
            <div class="ikon-kepala">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div>
                <h3>{{ $pengajar->exists ? $pengajar->nama_pengajar : 'Pengajar baru' }}</h3>
                <small>{{ $pengajar->exists ? 'Perbarui data pengajar di bawah ini.' : 'Lengkapi data pengajar di bawah ini.' }}</small>
            </div>
        </div>

        <form method="post" action="{{ $pengajar->exists ? route('pengajar.update', $pengajar) : route('pengajar.store') }}">
            @csrf
            @if ($pengajar->exists)
                @method('PUT')
            @endif

            <div class="kolom">
                <div class="penuh">
                    <label class="judul" for="nama_pengajar">Nama pengajar <span class="wajib">*</span></label>
                    <input type="text" id="nama_pengajar" name="nama_pengajar" maxlength="100" required autofocus
                           class="{{ $errors->has('nama_pengajar') ? 'salah' : '' }}"
                           value="{{ old('nama_pengajar', $pengajar->nama_pengajar) }}">
                    @error('nama_pengajar')<div class="galat">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="judul" for="spesialisasi">Spesialisasi</label>
                    <input type="text" id="spesialisasi" name="spesialisasi" maxlength="100"
                           placeholder="Contoh: Matematika"
                           class="{{ $errors->has('spesialisasi') ? 'salah' : '' }}"
                           value="{{ old('spesialisasi', $pengajar->spesialisasi) }}">
                    @error('spesialisasi')<div class="galat">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="judul" for="kontak">Kontak</label>
                    <input type="text" id="kontak" name="kontak" maxlength="15" inputmode="tel"
                           placeholder="08xxxxxxxxxx"
                           class="{{ $errors->has('kontak') ? 'salah' : '' }}"
                           value="{{ old('kontak', $pengajar->kontak) }}">
                    @error('kontak')
                        <div class="galat">{{ $message }}</div>
                    @else
                        <div class="petunjuk">8-15 angka, boleh diawali +</div>
                    @enderror
                </div>
            </div>

            <div class="tombol">
                <button class="btn hijau" type="submit">{{ $pengajar->exists ? 'Simpan Perubahan' : 'Simpan' }}</button>
                <a class="btn" style="background:#6c757d" href="{{ route('pengajar.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
