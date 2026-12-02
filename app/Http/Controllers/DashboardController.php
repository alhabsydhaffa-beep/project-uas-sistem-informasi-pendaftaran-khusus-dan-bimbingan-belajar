<?php

namespace App\Http\Controllers;

use App\Models\Kursus;
use App\Models\Pendaftaran;
use App\Models\Pengajar;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // ---- Kartu ringkasan ----
        $total = [
            'siswa'       => Siswa::count(),
            'kursus'      => Kursus::count(),
            'pengajar'    => Pengajar::count(),
            'pendaftaran' => Pendaftaran::count(),
        ];

        // ---- Pendapatan: jumlah harga kursus per status pembayaran (JOIN) ----
        $pendapatan = DB::table('pendaftaran as p')
            ->join('kursus as k', 'k.id_kursus', '=', 'p.id_kursus')
            ->select('p.status_pembayaran', DB::raw('COUNT(*) as jumlah'), DB::raw('COALESCE(SUM(k.harga), 0) as total'))
            ->groupBy('p.status_pembayaran')
            ->get()
            ->keyBy('status_pembayaran');

        $lunas   = $pendapatan->get('Lunas');
        $pending = $pendapatan->get('Pending');

        $uang = [
            'lunas'          => (float) ($lunas->total ?? 0),
            'lunas_jumlah'   => (int) ($lunas->jumlah ?? 0),
            'pending'        => (float) ($pending->total ?? 0),
            'pending_jumlah' => (int) ($pending->jumlah ?? 0),
        ];

        // ---- 5 pendaftaran terbaru (JOIN siswa + kursus) ----
        $terbaru = DB::table('pendaftaran as p')
            ->join('siswa as s', 's.id_siswa', '=', 'p.id_siswa')
            ->join('kursus as k', 'k.id_kursus', '=', 'p.id_kursus')
            ->select('p.id_pendaftaran', 'p.tanggal_daftar', 'p.status_pembayaran', 's.nama', 'k.nama_kursus')
            ->orderByDesc('p.tanggal_daftar')
            ->orderByDesc('p.id_pendaftaran')
            ->limit(5)
            ->get();

        // ---- Kursus terpopuler: jumlah pendaftar per kursus ----
        $populer = DB::table('kursus as k')
            ->leftJoin('pendaftaran as p', 'p.id_kursus', '=', 'k.id_kursus')
            ->select('k.id_kursus', 'k.nama_kursus', DB::raw('COUNT(p.id_pendaftaran) as jumlah'))
            ->groupBy('k.id_kursus', 'k.nama_kursus')
            ->orderByDesc('jumlah')
            ->orderBy('k.nama_kursus')
            ->limit(5)
            ->get();

        $maks = max(1, (int) $populer->max('jumlah'));

        return view('dashboard.index', compact('total', 'uang', 'terbaru', 'populer', 'maks'));
    }
}
