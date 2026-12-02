@extends('layouts.app')

@section('judul', 'Data Kursus')

@section('isi')
    @include('partials.gaya-daftar')

    <div class="atas">
        <form method="get" action="{{ route('kursus.index') }}" class="filter">
            <div class="cari">
                <svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="cari" placeholder="Cari nama atau deskripsi kursus..." value="{{ $cari }}">
            </div>
            <button class="btn biru" type="submit">Cari</button>
            @if ($cari !== '')
                <a class="btn abu" href="{{ route('kursus.index') }}">Reset</a>
            @endif
        </form>

        <a class="btn hijau" href="{{ route('kursus.create') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Kursus
        </a>
    </div>

    <div class="info">
        <span class="chip">{{ $kursus->count() }} kursus</span>
        @if ($cari !== '')
            <span class="chip cari-chip">Hasil untuk "{{ $cari }}"</span>
        @endif
    </div>

    <div class="bungkus">
        <div class="gulir">
            <table class="daftar">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Kursus</th>
                        <th>Harga</th>
                        <th>Jadwal</th>
                        <th>Pendaftar</th>
                        <th style="width:150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kursus as $k)
                        <tr>
                            <td class="muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="orang">
                                    <div class="avatar" style="background:hsl({{ ($k->id_kursus * 47) % 360 }},55%,46%)">
                                        {{ mb_strtoupper(mb_substr($k->nama_kursus, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="nama">{{ $k->nama_kursus }}</div>
                                        <div class="muted">{{ \Illuminate\Support\Str::limit($k->deskripsi ?? '-', 60) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="angka nama">Rp {{ number_format((float) $k->harga, 0, ',', '.') }}</td>
                            <td><span class="lencana {{ $k->jadwal_count ? '' : 'nol' }}">{{ $k->jadwal_count }} jadwal</span></td>
                            <td><span class="lencana {{ $k->pendaftaran_count ? '' : 'nol' }}">{{ $k->pendaftaran_count }} siswa</span></td>
                            <td>
                                <div class="aksi">
                                    <a class="btn kecil biru" href="{{ route('kursus.edit', $k) }}">Ubah</a>
                                    <form method="post" action="{{ route('kursus.destroy', $k) }}" style="margin:0"
                                          onsubmit="return confirm({{ Illuminate\Support\Js::from('Hapus kursus ' . $k->nama_kursus . '? ' . $k->jadwal_count . ' jadwal dan ' . $k->pendaftaran_count . ' pendaftaran kursus ini ikut terhapus.') }})">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn kecil merah" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="kosong">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                    @if ($cari !== '')
                                        <p>Tidak ada kursus yang cocok dengan "{{ $cari }}".</p>
                                        <a class="btn abu" href="{{ route('kursus.index') }}">Tampilkan semua</a>
                                    @else
                                        <p>Belum ada data kursus.</p>
                                        <a class="btn hijau" href="{{ route('kursus.create') }}">Tambah kursus pertama</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <p class="catatan">Menghapus kursus juga menghapus jadwal dan pendaftarannya.</p>
@endsection
