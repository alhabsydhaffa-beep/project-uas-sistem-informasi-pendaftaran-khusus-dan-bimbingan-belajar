@extends('layouts.app')

@section('judul', 'Data Pengajar')

@section('isi')
    @include('partials.gaya-daftar')

    <div class="atas">
        <form method="get" action="{{ route('pengajar.index') }}" class="filter">
            <div class="cari">
                <svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="cari" placeholder="Cari nama, spesialisasi, atau kontak..." value="{{ $cari }}">
            </div>
            <button class="btn biru" type="submit">Cari</button>
            @if ($cari !== '')
                <a class="btn abu" href="{{ route('pengajar.index') }}">Reset</a>
            @endif
        </form>

        <a class="btn hijau" href="{{ route('pengajar.create') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Pengajar
        </a>
    </div>

    <div class="info">
        <span class="chip">{{ $pengajar->count() }} pengajar</span>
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
                        <th>Pengajar</th>
                        <th>Spesialisasi</th>
                        <th>Kontak</th>
                        <th>Jadwal</th>
                        <th style="width:150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajar as $p)
                        <tr>
                            <td class="muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="orang">
                                    <div class="avatar" style="background:hsl({{ ($p->id_pengajar * 47) % 360 }},55%,46%)">
                                        {{ mb_strtoupper(mb_substr($p->nama_pengajar, 0, 1)) }}
                                    </div>
                                    <div class="nama">{{ $p->nama_pengajar }}</div>
                                </div>
                            </td>
                            <td>{{ $p->spesialisasi ?: '-' }}</td>
                            <td>{{ $p->kontak ?: '-' }}</td>
                            <td><span class="lencana {{ $p->jadwal_count ? '' : 'nol' }}">{{ $p->jadwal_count }} jadwal</span></td>
                            <td>
                                <div class="aksi">
                                    <a class="btn kecil biru" href="{{ route('pengajar.edit', $p) }}">Ubah</a>
                                    <form method="post" action="{{ route('pengajar.destroy', $p) }}" style="margin:0"
                                          onsubmit="return confirm({{ Illuminate\Support\Js::from('Hapus pengajar ' . $p->nama_pengajar . '? Jadwalnya tetap ada, tetapi kolom pengajarnya menjadi kosong.') }})">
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
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    @if ($cari !== '')
                                        <p>Tidak ada pengajar yang cocok dengan "{{ $cari }}".</p>
                                        <a class="btn abu" href="{{ route('pengajar.index') }}">Tampilkan semua</a>
                                    @else
                                        <p>Belum ada data pengajar.</p>
                                        <a class="btn hijau" href="{{ route('pengajar.create') }}">Tambah pengajar pertama</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
