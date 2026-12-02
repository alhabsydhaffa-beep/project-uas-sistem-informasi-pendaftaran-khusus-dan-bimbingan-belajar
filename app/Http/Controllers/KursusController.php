<?php

namespace App\Http\Controllers;

use App\Http\Requests\KursusRequest;
use App\Models\Kursus;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KursusController extends Controller
{
    // TAMPIL + CARI
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $kursus = Kursus::query()
            ->withCount(['jadwal', 'pendaftaran'])
            ->when($cari !== '', function ($query) use ($cari) {
                $like = '%' . addcslashes($cari, '%_\\') . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('nama_kursus', 'like', $like)
                      ->orWhere('deskripsi', 'like', $like);
                });
            })
            ->orderBy('nama_kursus')
            ->get();

        return view('kursus.index', compact('kursus', 'cari'));
    }

    public function create(): View
    {
        return view('kursus.form', ['kursus' => new Kursus()]);
    }

    public function store(KursusRequest $request): RedirectResponse
    {
        Kursus::create($request->validated());

        return redirect()->route('kursus.index')->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function edit(Kursus $kursus): View
    {
        return view('kursus.form', compact('kursus'));
    }

    public function update(KursusRequest $request, Kursus $kursus): RedirectResponse
    {
        $kursus->update($request->validated());

        return redirect()->route('kursus.index')->with('success', 'Kursus berhasil diubah.');
    }

    // HAPUS: jadwal dan pendaftaran kursus ini ikut terhapus (FK ON DELETE CASCADE)
    public function destroy(Kursus $kursus): RedirectResponse
    {
        try {
            $kursus->delete();
            $pesan = ['success', 'Kursus berhasil dihapus.'];
        } catch (QueryException $e) {
            $pesan = ['error', 'Kursus gagal dihapus.'];
        }

        return redirect()->route('kursus.index')->with(...$pesan);
    }
}
