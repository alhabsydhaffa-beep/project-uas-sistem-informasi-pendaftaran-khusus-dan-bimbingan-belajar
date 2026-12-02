@extends('layouts.app')

@section('judul', 'Data Pendaftaran')

@section('isi')
    <style>
        .atas,.atas *{box-sizing:border-box}
        .atas{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:16px}
        .filter{display:flex;flex-wrap:wrap;gap:8px;flex:1;min-width:260px;max-width:680px}
        .cari{position:relative;flex:1;min-width:220px}
        .cari .ikon{position:absolute;left:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:#888;pointer-events:none}
        .cari input{width:100%;padding:10px 12px 10px 36px;border:1px solid #cfd6df;border-radius:8px;font-size:14px}
        .cari input:focus,.filter select:focus{outline:2px solid #0b5ed7;border-color:#0b5ed7}
        .filter select{width:auto;padding:10px 12px;border:1px solid #cfd6df;border-radius:8px;font-size:14px;background:#fff}
        .btn{display:inline-flex;align-items:center;gap:6px;padding:9px 14px;border-radius:8px;font-size:14px;font-weight:600}
        .btn svg{width:16px;height:16px}
        .btn.kecil{padding:6px 10px;font-size:13px}
        .btn.abu{background:#6c757d}
        .info{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:10px;font-size:14px;color:#555}
        .chip{background:#e7f0ff;color:#0b5ed7;padding:3px 10px;border-radius:999px;font-size:13px;font-weight:600}
        .chip.cari-chip{background:#fff3cd;color:#7a5b00}
        .bungkus{background:#fff;border:1px solid #e1e5ea;border-radius:12px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.05)}
        .gulir{overflow-x:auto}
        table.daftar{margin:0;border:0;min-width:900px}
        table.daftar th{background:#f6f8fb;border:0;border-bottom:1px solid #e1e5ea;color:#4b5563;font-size:12px;
                        text-transform:uppercase;letter-spacing:.04em;padding:12px 14px}
        table.daftar td{border:0;border-bottom:1px solid #eef1f5;padding:12px 14px;vertical-align:middle;font-size:14px}
        table.daftar tbody tr:last-child td{border-bottom:0}
        table.daftar tbody tr:hover{background:#f9fbff}
        .orang{display:flex;align-items:center;gap:12px}
        .avatar{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;
                color:#fff;font-weight:700;font-size:15px;flex:none}
        .nama{font-weight:600}
        .muted{color:#888;font-size:13px}
        .harga{font-weight:600;white-space:nowrap}
        .lencana{display:inline-flex;align-items:center;gap:6px;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:700}
        .lencana::before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}
        .lencana.Lunas{background:#e8f6ee;color:#0f7a43}
        .lencana.Pending{background:#fff8e1;color:#9a6b00}
        .aksi{display:flex;gap:6px;flex-wrap:wrap}
        .kosong{text-align:center;padding:48px 16px;color:#6b7280}
        .kosong svg{width:48px;height:48px;color:#c3cad4;margin-bottom:8px}
        .kosong p{margin:6px 0 14px}
        .catatan{font-size:12px;color:#888;margin:10px 2px 0}
    </style>

    @php $adaFilter = $cari !== '' || $status; @endphp

    <div class="atas">
        <form method="get" action="{{ route('pendaftaran.index') }}" class="filter">
            <div class="cari">
                <svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="cari" placeholder="Cari siswa, kursus, atau pengajar..." value="{{ $cari }}">
            </div>
            <select name="status" aria-label="Filter status pembayaran">
                <option value="">Semua status</option>
                <option value="Pending" @selected($status === 'Pending')>Pending</option>
                <option value="Lunas" @selected($status === 'Lunas')>Lunas</option>
            </select>
            <button class="btn biru" type="submit">Cari</button>
            @if ($adaFilter)
                <a class="btn abu" href="{{ route('pendaftaran.index') }}">Reset</a>
            @endif
        </form>

        <a class="btn hijau" href="{{ route('pendaftaran.create') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Pendaftaran
        </a>
    </div>

    <div class="info">
        <span class="chip">{{ $data->count() }} baris</span>
        @if ($cari !== '')
            <span class="chip cari-chip">Hasil untuk "{{ $cari }}"</span>
        @endif
        @if ($status)
            <span class="chip cari-chip">Status: {{ $status }}</span>
        @endif
    </div>

    <div class="bungkus">
        <div class="gulir">
            <table class="daftar">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Siswa</th>
                        <th>Kursus</th>
                        <th>Jadwal &amp; Pengajar</th>
                        <th>Tgl Daftar</th>
                        <th>Pembayaran</th>
                        <th style="width:150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $r)
                        <tr>
                            <td class="muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="orang">
                                    <div class="avatar" style="background:hsl({{ (crc32($r->nama) % 360) }},55%,46%)">
                                        {{ mb_strtoupper(mb_substr($r->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="nama">{{ $r->nama }}</div>
                                        <div class="muted">{{ $r->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="nama">{{ $r->nama_kursus }}</div>
                                <div class="harga muted">Rp {{ number_format((float) $r->harga, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                @if ($r->hari)
                                    <div>{{ $r->hari }}, {{ substr($r->jam_mulai, 0, 5) }}-{{ substr($r->jam_selesai, 0, 5) }}</div>
                                    <div class="muted">{{ $r->nama_pengajar ?? '-' }}</div>
                                @else
                                    <span class="muted">Belum ada jadwal</span>
                                @endif
                            </td>
                            <td>{{ \Illuminate\Support\Carbon::parse($r->tanggal_daftar)->format('d/m/Y') }}</td>
                            <td><span class="lencana {{ $r->status_pembayaran }}">{{ $r->status_pembayaran }}</span></td>
                            <td>
                                <div class="aksi">
                                    <a class="btn kecil biru" href="{{ route('pendaftaran.edit', $r->id_pendaftaran) }}">Ubah</a>
                                    <form method="post" action="{{ route('pendaftaran.destroy', $r->id_pendaftaran) }}" style="margin:0"
                                          onsubmit="return confirm({{ Illuminate\Support\Js::from('Hapus pendaftaran ' . $r->nama . ' di kursus ' . $r->nama_kursus . '?') }})">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn kecil merah" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="kosong">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                    @if ($adaFilter)
                                        <p>Tidak ada pendaftaran yang cocok dengan pencarian.</p>
                                        <a class="btn abu" href="{{ route('pendaftaran.index') }}">Tampilkan semua</a>
                                    @else
                                        <p>Belum ada data pendaftaran.</p>
                                        <a class="btn hijau" href="{{ route('pendaftaran.create') }}">Tambah pendaftaran pertama</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <p class="catatan">Jika satu kursus punya beberapa jadwal, pendaftarannya tampil satu baris per jadwal.</p>
@endsection
