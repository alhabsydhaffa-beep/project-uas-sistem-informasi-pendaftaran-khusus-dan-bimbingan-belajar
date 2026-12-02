@extends('layouts.app')

@section('judul', 'Data Jadwal')

@section('isi')
    @include('partials.gaya-daftar')

    @php $adaFilter = $cari !== '' || $hari; @endphp

    <div class="atas">
        <form method="get" action="{{ route('jadwal.index') }}" class="filter">
            <div class="cari">
                <svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="cari" placeholder="Cari kursus atau pengajar..." value="{{ $cari }}">
            </div>
            <select name="hari" aria-label="Filter hari">
                <option value="">Semua hari</option>
                @foreach (\App\Models\Jadwal::HARI as $h)
                    <option value="{{ $h }}" @selected($hari === $h)>{{ $h }}</option>
                @endforeach
            </select>
            <button class="btn biru" type="submit">Cari</button>
            @if ($adaFilter)
                <a class="btn abu" href="{{ route('jadwal.index') }}">Reset</a>
            @endif
        </form>

        <a class="btn hijau" href="{{ route('jadwal.create') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Jadwal
        </a>
    </div>

    <div class="info">
        <span class="chip">{{ $jadwal->count() }} jadwal</span>
        @if ($cari !== '')
            <span class="chip cari-chip">Hasil untuk "{{ $cari }}"</span>
        @endif
        @if ($hari)
            <span class="chip cari-chip">Hari: {{ $hari }}</span>
        @endif
    </div>

    <div class="bungkus">
        <div class="gulir">
            <table class="daftar">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Kursus</th>
                        <th>Pengajar</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th style="width:150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwal as $j)
                        <tr>
                            <td class="muted">{{ $loop->iteration }}</td>
                            <td class="nama">{{ $j->kursus?->nama_kursus ?? '-' }}</td>
                            <td>
                                @if ($j->pengajar)
                                    {{ $j->pengajar->nama_pengajar }}
                                @else
                                    <span class="muted">Belum ditentukan</span>
                                @endif
                            </td>
                            <td><span class="lencana">{{ $j->hari }}</span></td>
                            <td class="angka">{{ substr((string) $j->jam_mulai, 0, 5) }} - {{ substr((string) $j->jam_selesai, 0, 5) }}</td>
                            <td>
                                <div class="aksi">
                                    <a class="btn kecil biru" href="{{ route('jadwal.edit', $j) }}">Ubah</a>
                                    <form method="post" action="{{ route('jadwal.destroy', $j) }}" style="margin:0"
                                          onsubmit="return confirm({{ Illuminate\Support\Js::from('Hapus jadwal ' . ($j->kursus?->nama_kursus ?? '') . ' hari ' . $j->hari . '?') }})">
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
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    @if ($adaFilter)
                                        <p>Tidak ada jadwal yang cocok dengan pencarian.</p>
                                        <a class="btn abu" href="{{ route('jadwal.index') }}">Tampilkan semua</a>
                                    @else
                                        <p>Belum ada jadwal.</p>
                                        <a class="btn hijau" href="{{ route('jadwal.create') }}">Tambah jadwal pertama</a>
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
