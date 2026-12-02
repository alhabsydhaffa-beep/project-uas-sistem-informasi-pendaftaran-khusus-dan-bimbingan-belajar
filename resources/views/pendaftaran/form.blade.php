@extends('layouts.app')

@section('judul', $pendaftaran->exists ? 'Ubah Pendaftaran' : 'Tambah Pendaftaran')

@section('isi')
    <style>
        .kartu-form{max-width:640px;background:#fff;border:1px solid #e1e5ea;border-radius:12px;padding:24px;
                    box-shadow:0 1px 3px rgba(0,0,0,.05)}
        .kartu-form .kepala{display:flex;align-items:center;gap:12px;margin-bottom:18px;padding-bottom:16px;border-bottom:1px solid #eef1f5}
        .kartu-form .ikon-kepala{width:48px;height:48px;border-radius:50%;background:#0b5ed7;color:#fff;display:flex;
                                 align-items:center;justify-content:center}
        .kartu-form .ikon-kepala svg{width:24px;height:24px}
        .kartu-form .kepala h3{margin:0;font-size:17px}
        .kartu-form .kepala small{color:#777}
        .kolom{display:grid;gap:16px;grid-template-columns:1fr 1fr}
        .kolom .penuh{grid-column:1 / -1}
        @media (max-width:560px){.kolom{grid-template-columns:1fr}}
        .kartu-form label.judul{display:block;margin:0 0 6px;font-size:14px;font-weight:bold}
        .kartu-form .wajib{color:#dc3545}
        .kartu-form select,.kartu-form input[type=date]{width:100%;padding:10px 12px;border:1px solid #cfd6df;border-radius:8px;
                                                        font-size:14px;font-family:inherit;background:#fff}
        .kartu-form select:focus,.kartu-form input[type=date]:focus{outline:2px solid #0b5ed7;border-color:#0b5ed7}
        .kartu-form .salah{border-color:#dc3545}
        .kartu-form .galat{font-size:12px;color:#dc3545;margin-top:4px}
        .biaya{display:none;align-items:center;justify-content:space-between;gap:10px;background:#eef6ff;border:1px solid #cfe2ff;
               border-radius:8px;padding:10px 14px;font-size:14px}
        .biaya.tampil{display:flex}
        .biaya strong{font-size:18px;color:#0b5ed7}
        .pilihan{display:flex;gap:10px}
        .pilihan input{position:absolute;opacity:0;pointer-events:none}
        .pilihan label{flex:1;text-align:center;padding:10px 12px;border:1px solid #cfd6df;border-radius:8px;cursor:pointer;
                       font-size:14px;font-weight:600;color:#555;background:#fff}
        .pilihan input:focus-visible + label{outline:2px solid #0b5ed7}
        .pilihan input:checked + label.pending{background:#fff8e1;border-color:#e0a800;color:#7a5b00}
        .pilihan input:checked + label.lunas{background:#e8f6ee;border-color:#198754;color:#0f5132}
        .tombol{display:flex;gap:10px;margin-top:22px}
        .tombol .btn{padding:10px 18px;border-radius:8px;font-size:14px;font-weight:600}
    </style>

    @php
        $siswaTerpilih  = (string) old('id_siswa', $pendaftaran->id_siswa);
        $kursusTerpilih = (string) old('id_kursus', $pendaftaran->id_kursus);
        $tanggal        = old('tanggal_daftar', $pendaftaran->tanggal_daftar?->format('Y-m-d') ?? now()->format('Y-m-d'));
        $status         = old('status_pembayaran', $pendaftaran->status_pembayaran ?? 'Pending');
    @endphp

    <div class="kartu-form">
        <div class="kepala">
            <div class="ikon-kepala">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
            <div>
                <h3>{{ $pendaftaran->exists ? 'Ubah pendaftaran' : 'Pendaftaran baru' }}</h3>
                <small>{{ $pendaftaran->exists ? 'Perbarui data pendaftaran di bawah ini.' : 'Pilih siswa dan kursus yang diikuti.' }}</small>
            </div>
        </div>

        <form method="post"
              action="{{ $pendaftaran->exists ? route('pendaftaran.update', $pendaftaran) : route('pendaftaran.store') }}">
            @csrf
            @if ($pendaftaran->exists)
                @method('PUT')
            @endif

            <div class="kolom">
                <div class="penuh">
                    <label class="judul" for="id_siswa">Siswa <span class="wajib">*</span></label>
                    <select id="id_siswa" name="id_siswa" required class="{{ $errors->has('id_siswa') ? 'salah' : '' }}">
                        <option value="">-- pilih siswa --</option>
                        @foreach ($daftarSiswa as $s)
                            <option value="{{ $s->id_siswa }}" @selected($siswaTerpilih === (string) $s->id_siswa)>
                                {{ $s->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_siswa')<div class="galat">{{ $message }}</div>@enderror
                    @if ($daftarSiswa->isEmpty())
                        <div class="galat">Belum ada siswa. <a href="{{ route('siswa.create') }}">Tambah siswa dulu</a>.</div>
                    @endif
                </div>

                <div class="penuh">
                    <label class="judul" for="id_kursus">Kursus <span class="wajib">*</span></label>
                    <select id="id_kursus" name="id_kursus" required class="{{ $errors->has('id_kursus') ? 'salah' : '' }}">
                        <option value="">-- pilih kursus --</option>
                        @foreach ($daftarKursus as $k)
                            <option value="{{ $k->id_kursus }}" data-harga="{{ (int) $k->harga }}"
                                    @selected($kursusTerpilih === (string) $k->id_kursus)>
                                {{ $k->nama_kursus }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kursus')<div class="galat">{{ $message }}</div>@enderror
                    @if ($daftarKursus->isEmpty())
                        <div class="galat">Belum ada kursus di database. Isi tabel <code>kursus</code> terlebih dahulu.</div>
                    @endif
                </div>

                <div class="penuh">
                    <div class="biaya" id="biaya">
                        <span>Biaya kursus</span>
                        <strong id="biaya-angka">Rp 0</strong>
                    </div>
                </div>

                <div>
                    <label class="judul" for="tanggal_daftar">Tanggal daftar <span class="wajib">*</span></label>
                    <input type="date" id="tanggal_daftar" name="tanggal_daftar" required
                           class="{{ $errors->has('tanggal_daftar') ? 'salah' : '' }}" value="{{ $tanggal }}">
                    @error('tanggal_daftar')<div class="galat">{{ $message }}</div>@enderror
                </div>

                <div>
                    <span class="judul" style="display:block;margin:0 0 6px;font-size:14px;font-weight:bold">
                        Status pembayaran <span class="wajib">*</span>
                    </span>
                    <div class="pilihan">
                        <input type="radio" id="st-pending" name="status_pembayaran" value="Pending" @checked($status === 'Pending')>
                        <label class="pending" for="st-pending">Pending</label>
                        <input type="radio" id="st-lunas" name="status_pembayaran" value="Lunas" @checked($status === 'Lunas')>
                        <label class="lunas" for="st-lunas">Lunas</label>
                    </div>
                    @error('status_pembayaran')<div class="galat">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="tombol">
                <button class="btn hijau" type="submit">{{ $pendaftaran->exists ? 'Simpan Perubahan' : 'Simpan' }}</button>
                <a class="btn" style="background:#6c757d" href="{{ route('pendaftaran.index') }}">Batal</a>
            </div>
        </form>
    </div>

    <script>
        // Tampilkan biaya kursus yang dipilih
        const pilihKursus = document.getElementById('id_kursus');
        const kotakBiaya  = document.getElementById('biaya');
        const angkaBiaya  = document.getElementById('biaya-angka');

        function perbaruiBiaya() {
            const opsi  = pilihKursus.options[pilihKursus.selectedIndex];
            const harga = opsi ? opsi.dataset.harga : undefined;
            if (harga === undefined) {
                kotakBiaya.classList.remove('tampil');
                return;
            }
            angkaBiaya.textContent = 'Rp ' + Number(harga).toLocaleString('id-ID');
            kotakBiaya.classList.add('tampil');
        }

        pilihKursus.addEventListener('change', perbaruiBiaya);
        perbaruiBiaya();
    </script>
@endsection
