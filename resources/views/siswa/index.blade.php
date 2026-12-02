@extends('layouts.app')

@section('judul', 'Data Siswa')

@section('isi')
    <style>
        .atas,.atas *{box-sizing:border-box}
        .atas{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:16px}
        .cari{position:relative;flex:1;min-width:240px;max-width:460px;display:flex;gap:8px}
        .cari .ikon{position:absolute;left:11px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:#888;pointer-events:none}
        .cari input{width:100%;padding:10px 12px 10px 36px;border:1px solid #cfd6df;border-radius:8px;font-size:14px}
        .cari input:focus{outline:2px solid #0b5ed7;border-color:#0b5ed7}
        .btn{display:inline-flex;align-items:center;gap:6px;padding:9px 14px;border-radius:8px;font-size:14px;font-weight:600}
        .btn svg{width:16px;height:16px}
        .btn.kecil{padding:6px 10px;font-size:13px}
        .btn.abu{background:#6c757d}
        .info{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:10px;font-size:14px;color:#555}
        .chip{background:#e7f0ff;color:#0b5ed7;padding:3px 10px;border-radius:999px;font-size:13px;font-weight:600}
        .chip.cari-chip{background:#fff3cd;color:#7a5b00}
        .bungkus{background:#fff;border:1px solid #e1e5ea;border-radius:12px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.05)}
        .gulir{overflow-x:auto}
        table.siswa{margin:0;border:0;min-width:760px}
        table.siswa th{background:#f6f8fb;border:0;border-bottom:1px solid #e1e5ea;color:#4b5563;font-size:12px;
                       text-transform:uppercase;letter-spacing:.04em;padding:12px 14px}
        table.siswa td{border:0;border-bottom:1px solid #eef1f5;padding:12px 14px;vertical-align:middle;font-size:14px}
        table.siswa tbody tr:last-child td{border-bottom:0}
        table.siswa tbody tr:hover{background:#f9fbff}
        .orang{display:flex;align-items:center;gap:12px}
        .avatar{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;
                color:#fff;font-weight:700;font-size:15px;flex:none}
        .nama{font-weight:600}
        .muted{color:#888}
        .aksi{display:flex;gap:6px;flex-wrap:wrap}
        .kosong{text-align:center;padding:48px 16px;color:#6b7280}
        .kosong svg{width:48px;height:48px;color:#c3cad4;margin-bottom:8px}
        .kosong p{margin:6px 0 14px}
    </style>

    <div class="atas">
        <form method="get" action="{{ route('siswa.index') }}" class="cari">
            <svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" name="cari" placeholder="Cari nama, email, atau telepon..." value="{{ $cari }}">
            <button class="btn biru" type="submit">Cari</button>
            @if ($cari !== '')
                <a class="btn abu" href="{{ route('siswa.index') }}">Reset</a>
            @endif
        </form>

        <a class="btn hijau" href="{{ route('siswa.create') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Siswa
        </a>
    </div>

    <div class="info">
        <span class="chip">{{ $siswa->count() }} siswa</span>
        @if ($cari !== '')
            <span class="chip cari-chip">Hasil untuk "{{ $cari }}"</span>
        @endif
    </div>

    <div class="bungkus">
        <div class="gulir">
            <table class="siswa">
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Siswa</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th style="width:170px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $s)
                        <tr>
                            <td class="muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="orang">
                                    <div class="avatar" style="background:hsl({{ ($s->id_siswa * 47) % 360 }},55%,46%)">
                                        {{ mb_strtoupper(mb_substr($s->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="nama">{{ $s->nama }}</div>
                                        <div class="muted">{{ $s->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $s->telepon ?: '-' }}</td>
                            <td>{{ $s->alamat ?: '-' }}</td>
                            <td>
                                <div class="aksi">
                                    <a class="btn kecil biru" href="{{ route('siswa.edit', $s) }}">Ubah</a>
                                    <form method="post" action="{{ route('siswa.destroy', $s) }}" style="margin:0"
                                          onsubmit="return confirm({{ Illuminate\Support\Js::from('Hapus siswa ' . $s->nama . ' beserta data pendaftarannya?') }})">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn kecil merah" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="kosong">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                    @if ($cari !== '')
                                        <p>Tidak ada siswa yang cocok dengan "{{ $cari }}".</p>
                                        <a class="btn abu" href="{{ route('siswa.index') }}">Tampilkan semua</a>
                                    @else
                                        <p>Belum ada data siswa.</p>
                                        <a class="btn hijau" href="{{ route('siswa.create') }}">Tambah siswa pertama</a>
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
