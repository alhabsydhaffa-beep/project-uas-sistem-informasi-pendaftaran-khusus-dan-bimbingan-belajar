<?php

namespace App\Http\Controllers;

use App\Http\Requests\JadwalRequest;
use App\Models\Jadwal;
use App\Models\Kursus;
use App\Models\Pengajar;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    // TAMPIL + CARI (kursus / pengajar) + FILTER HARI
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));
        $hari = $request->query('hari');
        if (!in_array($hari, Jadwal::HARI, true)) {
            $hari = null;
        }

        $jadwal = Jadwal::query()
            ->with(['kursus', 'pengajar'])
            ->when($cari !== '', function ($query) use ($cari) {
                $like = '%' . addcslashes($cari, '%_\\') . '%';
                $query->where(function ($q) use ($like) {
                    $q->whereHas('kursus', fn ($k) => $k->where('nama_kursus', 'like', $like))
                      ->orWhereHas('pengajar', fn ($p) => $p->where('nama_pengajar', 'like', $like));
                });
            })
            ->when($hari, fn ($query) => $query->where('hari', $hari))
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
            ->orderBy('jam_mulai')
            ->get();

        return view('jadwal.index', compact('jadwal', 'cari', 'hari'));
    }

    public function create(): View
    {
        return view('jadwal.form', $this->dataForm(new Jadwal()));
    }

    public function store(JadwalRequest $request): RedirectResponse
    {
        Jadwal::create($request->validated());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal): View
    {
        return view('jadwal.form', $this->dataForm($jadwal));
    }

    public function update(JadwalRequest $request, Jadwal $jadwal): RedirectResponse
    {
        $jadwal->update($request->validated());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diubah.');
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        try {
            $jadwal->delete();
            $pesan = ['success', 'Jadwal berhasil dihapus.'];
        } catch (QueryException $e) {
            $pesan = ['error', 'Jadwal gagal dihapus.'];
        }

        return redirect()->route('jadwal.index')->with(...$pesan);
    }

    private function dataForm(Jadwal $jadwal): array
    {
        return [
            'jadwal'       => $jadwal,
            'daftarKursus' => Kursus::orderBy('nama_kursus')->get(['id_kursus', 'nama_kursus']),
            'daftarPengajar' => Pengajar::orderBy('nama_pengajar')->get(['id_pengajar', 'nama_pengajar', 'spesialisasi']),
        ];
    }
}
