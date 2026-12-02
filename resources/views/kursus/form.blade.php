@extends('layouts.app')

@section('judul', $kursus->exists ? 'Ubah Kursus' : 'Tambah Kursus')

@section('isi')
    @include('partials.gaya-form')

    <div class="kartu-form">
        <div class="kepala">
            <div class="ikon-kepala">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div>
                <h3>{{ $kursus->exists ? $kursus->nama_kursus : 'Kursus baru' }}</h3>
                <small>{{ $kursus->exists ? 'Perbarui data kursus di bawah ini.' : 'Lengkapi data kursus di bawah ini.' }}</small>
            </div>
        </div>

        <form method="post" action="{{ $kursus->exists ? route('kursus.update', $kursus) : route('kursus.store') }}">
            @csrf
            @if ($kursus->exists)
                @method('PUT')
            @endif

            <div class="kolom">
                <div class="penuh">
                    <label class="judul" for="nama_kursus">Nama kursus <span class="wajib">*</span></label>
                    <input type="text" id="nama_kursus" name="nama_kursus" maxlength="100" required autofocus
                           class="{{ $errors->has('nama_kursus') ? 'salah' : '' }}"
                           value="{{ old('nama_kursus', $kursus->nama_kursus) }}">
                    @error('nama_kursus')<div class="galat">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="judul" for="harga">Harga (Rp) <span class="wajib">*</span></label>
                    <input type="number" id="harga" name="harga" min="0" max="99999999" step="any" required
                           placeholder="350000"
                           class="{{ $errors->has('harga') ? 'salah' : '' }}"
                           value="{{ old('harga', $kursus->exists ? (int) $kursus->harga : '') }}">
                    @error('harga')<div class="galat">{{ $message }}</div>@enderror
                </div>

                <div class="penuh">
                    <label class="judul" for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000"
                              class="{{ $errors->has('deskripsi') ? 'salah' : '' }}">{{ old('deskripsi', $kursus->deskripsi) }}</textarea>
                    @error('deskripsi')<div class="galat">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="tombol">
                <button class="btn hijau" type="submit">{{ $kursus->exists ? 'Simpan Perubahan' : 'Simpan' }}</button>
                <a class="btn" style="background:#6c757d" href="{{ route('kursus.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
