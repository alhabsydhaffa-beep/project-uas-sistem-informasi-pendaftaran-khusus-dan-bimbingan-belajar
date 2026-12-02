@extends('layouts.app')

@section('judul', $jadwal->exists ? 'Ubah Jadwal' : 'Tambah Jadwal')

@section('isi')
    @include('partials.gaya-form')

    @php
        $kursusTerpilih   = (string) old('id_kursus', $jadwal->id_kursus);
        $pengajarTerpilih = (string) old('id_pengajar', $jadwal->id_pengajar);
        $hariTerpilih     = old('hari', $jadwal->hari);
        $mulai   = old('jam_mulai', $jadwal->jam_mulai ? substr((string) $jadwal->jam_mulai, 0, 5) : '');
        $selesai = old('jam_selesai', $jadwal->jam_selesai ? substr((string) $jadwal->jam_selesai, 0, 5) : '');
    @endphp

    <div class="kartu-form">
        <div class="kepala">
            <div class="ikon-kepala">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div>
                <h3>{{ $jadwal->exists ? 'Ubah jadwal' : 'Jadwal baru' }}</h3>
                <small>Tentukan kursus, pengajar, hari, dan jam belajar.</small>
            </div>
        </div>

        <form method="post" action="{{ $jadwal->exists ? route('jadwal.update', $jadwal) : route('jadwal.store') }}">
            @csrf
            @if ($jadwal->exists)
                @method('PUT')
            @endif

            <div class="kolom">
                <div class="penuh">
                    <label class="judul" for="id_kursus">Kursus <span class="wajib">*</span></label>
                    <select id="id_kursus" name="id_kursus" required class="{{ $errors->has('id_kursus') ? 'salah' : '' }}">
                        <option value="">-- pilih kursus --</option>
                        @foreach ($daftarKursus as $k)
                            <option value="{{ $k->id_kursus }}" @selected($kursusTerpilih === (string) $k->id_kursus)>
                                {{ $k->nama_kursus }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kursus')<div class="galat">{{ $message }}</div>@enderror
                    @if ($daftarKursus->isEmpty())
                        <div class="galat">Belum ada kursus. <a href="{{ route('kursus.create') }}">Tambah kursus dulu</a>.</div>
                    @endif
                </div>

                <div class="penuh">
                    <label class="judul" for="id_pengajar">Pengajar</label>
                    <select id="id_pengajar" name="id_pengajar" class="{{ $errors->has('id_pengajar') ? 'salah' : '' }}">
                        <option value="">-- belum ditentukan --</option>
                        @foreach ($daftarPengajar as $p)
                            <option value="{{ $p->id_pengajar }}" @selected($pengajarTerpilih === (string) $p->id_pengajar)>
                                {{ $p->nama_pengajar }}@if ($p->spesialisasi) ({{ $p->spesialisasi }})@endif
                            </option>
                        @endforeach
                    </select>
                    @error('id_pengajar')<div class="galat">{{ $message }}</div>@enderror
                    @if ($daftarPengajar->isEmpty())
                        <div class="petunjuk">Belum ada pengajar. <a href="{{ route('pengajar.create') }}">Tambah pengajar</a>.</div>
                    @endif
                </div>

                <div class="penuh">
                    <label class="judul" for="hari">Hari <span class="wajib">*</span></label>
                    <select id="hari" name="hari" required class="{{ $errors->has('hari') ? 'salah' : '' }}">
                        <option value="">-- pilih hari --</option>
                        @foreach (\App\Models\Jadwal::HARI as $h)
                            <option value="{{ $h }}" @selected($hariTerpilih === $h)>{{ $h }}</option>
                        @endforeach
                    </select>
                    @error('hari')<div class="galat">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="judul" for="jam_mulai">Jam mulai <span class="wajib">*</span></label>
                    <input type="time" id="jam_mulai" name="jam_mulai" required
                           class="{{ $errors->has('jam_mulai') ? 'salah' : '' }}" value="{{ $mulai }}">
                    @error('jam_mulai')<div class="galat">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="judul" for="jam_selesai">Jam selesai <span class="wajib">*</span></label>
                    <input type="time" id="jam_selesai" name="jam_selesai" required
                           class="{{ $errors->has('jam_selesai') ? 'salah' : '' }}" value="{{ $selesai }}">
                    @error('jam_selesai')<div class="galat">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="tombol">
                <button class="btn hijau" type="submit">{{ $jadwal->exists ? 'Simpan Perubahan' : 'Simpan' }}</button>
                <a class="btn" style="background:#6c757d" href="{{ route('jadwal.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
