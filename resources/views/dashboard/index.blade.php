@extends('layouts.app')

@section('judul', 'Dashboard')

@section('isi')
    <style>
        .grid{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));margin-top:6px}
        .kartu{border:1px solid #ddd;border-radius:10px;padding:16px;background:#fff}
        .kartu .label{font-size:13px;color:#666}
        .kartu .angka{font-size:28px;font-weight:bold;margin-top:6px}
        .kartu .ket{font-size:12px;color:#777;margin-top:4px}
        .kartu.hijau{border-left:5px solid #198754}
        .kartu.kuning{border-left:5px solid #e0a800}
        .kartu.biru{border-left:5px solid #0b5ed7}
        .dua{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));margin-top:22px}
        .panel{border:1px solid #ddd;border-radius:10px;padding:16px;background:#fff}
        .panel h3{margin:0 0 10px;font-size:16px}
        .panel table{margin-top:0}
        .batang-baris{margin:10px 0}
        .batang-judul{display:flex;justify-content:space-between;font-size:14px;margin-bottom:4px}
        .batang-latar{background:#eef2f7;border-radius:6px;height:14px;overflow:hidden}
        .batang-isi{background:#0b5ed7;height:100%;border-radius:6px}
        .lencana{padding:2px 8px;border-radius:10px;font-size:12px;color:#fff}
        .lencana.Lunas{background:#198754}.lencana.Pending{background:#e0a800}
        .kosong{color:#777;font-size:14px;margin:6px 0}
    </style>

    <p style="margin:0 0 12px;color:#555">Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>

    {{-- Kartu ringkasan --}}
    <div class="grid">
        <div class="kartu biru">
            <div class="label">Total Siswa</div>
            <div class="angka">{{ number_format($total['siswa'], 0, ',', '.') }}</div>
            <div class="ket"><a href="{{ route('siswa.index') }}">Lihat data siswa</a></div>
        </div>
        <div class="kartu biru">
            <div class="label">Total Kursus</div>
            <div class="angka">{{ number_format($total['kursus'], 0, ',', '.') }}</div>
        </div>
        <div class="kartu biru">
            <div class="label">Total Pengajar</div>
            <div class="angka">{{ number_format($total['pengajar'], 0, ',', '.') }}</div>
        </div>
        <div class="kartu biru">
            <div class="label">Total Pendaftaran</div>
            <div class="angka">{{ number_format($total['pendaftaran'], 0, ',', '.') }}</div>
            <div class="ket"><a href="{{ route('pendaftaran.index') }}">Lihat pendaftaran</a></div>
        </div>
    </div>

    {{-- Pendapatan --}}
    <div class="grid" style="margin-top:14px">
        <div class="kartu hijau">
            <div class="label">Pendapatan Lunas</div>
            <div class="angka">Rp {{ number_format($uang['lunas'], 0, ',', '.') }}</div>
            <div class="ket">{{ $uang['lunas_jumlah'] }} pendaftaran lunas</div>
        </div>
        <div class="kartu kuning">
            <div class="label">Menunggu Pembayaran</div>
            <div class="angka">Rp {{ number_format($uang['pending'], 0, ',', '.') }}</div>
            <div class="ket">{{ $uang['pending_jumlah'] }} pendaftaran pending</div>
        </div>
    </div>

    <div class="dua">
        {{-- Pendaftaran terbaru --}}
        <div class="panel">
            <h3>Pendaftaran Terbaru</h3>
            @if ($terbaru->isEmpty())
                <p class="kosong">Belum ada pendaftaran.</p>
            @else
                <table>
                    <tr><th>Siswa</th><th>Kursus</th><th>Tanggal</th><th>Status</th></tr>
                    @foreach ($terbaru as $r)
                        <tr>
                            <td>{{ $r->nama }}</td>
                            <td>{{ $r->nama_kursus }}</td>
                            <td>{{ $r->tanggal_daftar }}</td>
                            <td><span class="lencana {{ $r->status_pembayaran }}">{{ $r->status_pembayaran }}</span></td>
                        </tr>
                    @endforeach
                </table>
            @endif
        </div>

        {{-- Kursus terpopuler --}}
        <div class="panel">
            <h3>Kursus Terpopuler</h3>
            @if ($populer->isEmpty())
                <p class="kosong">Belum ada data kursus.</p>
            @else
                @foreach ($populer as $k)
                    <div class="batang-baris">
                        <div class="batang-judul">
                            <span>{{ $k->nama_kursus }}</span>
                            <span>{{ $k->jumlah }} siswa</span>
                        </div>
                        <div class="batang-latar">
                            <div class="batang-isi" style="width: {{ round($k->jumlah / $maks * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
