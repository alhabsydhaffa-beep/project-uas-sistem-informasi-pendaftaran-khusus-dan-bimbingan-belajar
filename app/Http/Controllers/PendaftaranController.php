<?php

namespace App\Http\Controllers;

use App\Http\Requests\PendaftaranRequest;
use App\Models\Kursus;
use App\Models\Pendaftaran;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    private const STATUS = ['Pending', 'Lunas'];

    // TAMPIL + CARI dengan query JOIN
    public function index(Request $request): View
    {
        $cari   = trim((string) $request->query('cari', ''));
        $status = $request->query('status');
        if (!in_array($status, self::STATUS, true)) {
            $status = null;
        }

        // pendaftaran JOIN siswa JOIN kursus, lalu LEFT JOIN jadwal & pengajar
        // (kursus yang belum punya jadwal tetap tampil). Semua nilai di-bind oleh PDO.
        $data = DB::table('pendaftaran as p')
            ->join('siswa as s', 's.id_siswa', '=', 'p.id_siswa')
            ->join('kursus as k', 'k.id_kursus', '=', 'p.id_kursus')
            ->leftJoin('jadwal as j', 'j.id_kursus', '=', 'k.id_kursus')
            ->leftJoin('pengajar as pg', 'pg.id_pengajar', '=', 'j.id_pengajar')
            ->select(
                'p.id_pendaftaran', 'p.tanggal_daftar', 'p.status_pembayaran',
                's.nama', 's.email',
                'k.nama_kursus', 'k.harga',
                'j.hari', 'j.jam_mulai', 'j.jam_selesai',
                'pg.nama_pengajar'
            )
            ->when($cari !== '', function ($query) use ($cari) {
                $like = '%' . addcslashes($cari, '%_\\') . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('s.nama', 'like', $like)
                      ->orWhere('k.nama_kursus', 'like', $like)
                      ->orWhere('pg.nama_pengajar', 'like', $like);
                });
            })
            ->when($status, fn ($query) => $query->where('p.status_pembayaran', $status))
            ->orderByDesc('p.tanggal_daftar')
            ->orderBy('s.nama')
            ->orderBy('j.hari')
            ->get();

        return view('pendaftaran.index', compact('data', 'cari', 'status'));
    }

    // TAMBAH
    public function create(): View
    {
        return view('pendaftaran.form', [
            'pendaftaran' => new Pendaftaran(),
            'daftarSiswa' => Siswa::orderBy('nama')->get(['id_siswa', 'nama']),
            'daftarKursus' => Kursus::orderBy('nama_kursus')->get(['id_kursus', 'nama_kursus', 'harga']),
        ]);
    }

    public function store(PendaftaranRequest $request): RedirectResponse
    {
        Pendaftaran::create($request->validated());

        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil ditambahkan.');
    }

    // UBAH
    public function edit(Pendaftaran $pendaftaran): View
    {
        return view('pendaftaran.form', [
            'pendaftaran' => $pendaftaran,
            'daftarSiswa' => Siswa::orderBy('nama')->get(['id_siswa', 'nama']),
            'daftarKursus' => Kursus::orderBy('nama_kursus')->get(['id_kursus', 'nama_kursus', 'harga']),
        ]);
    }

    public function update(PendaftaranRequest $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $pendaftaran->update($request->validated());

        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil diubah.');
    }

    // HAPUS
    public function destroy(Pendaftaran $pendaftaran): RedirectResponse
    {
        $pendaftaran->delete();

        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil dihapus.');
    }
}
