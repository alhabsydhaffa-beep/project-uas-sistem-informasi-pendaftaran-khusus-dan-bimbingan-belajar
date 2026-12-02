<?php

namespace App\Http\Controllers;

use App\Http\Requests\PengajarRequest;
use App\Models\Pengajar;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengajarController extends Controller
{
    // TAMPIL + CARI
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $pengajar = Pengajar::query()
            ->withCount('jadwal')
            ->when($cari !== '', function ($query) use ($cari) {
                $like = '%' . addcslashes($cari, '%_\\') . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('nama_pengajar', 'like', $like)
                      ->orWhere('spesialisasi', 'like', $like)
                      ->orWhere('kontak', 'like', $like);
                });
            })
            ->orderBy('nama_pengajar')
            ->get();

        return view('pengajar.index', compact('pengajar', 'cari'));
    }

    public function create(): View
    {
        return view('pengajar.form', ['pengajar' => new Pengajar()]);
    }

    public function store(PengajarRequest $request): RedirectResponse
    {
        Pengajar::create($request->validated());

        return redirect()->route('pengajar.index')->with('success', 'Pengajar berhasil ditambahkan.');
    }

    public function edit(Pengajar $pengajar): View
    {
        return view('pengajar.form', compact('pengajar'));
    }

    public function update(PengajarRequest $request, Pengajar $pengajar): RedirectResponse
    {
        $pengajar->update($request->validated());

        return redirect()->route('pengajar.index')->with('success', 'Pengajar berhasil diubah.');
    }

    // HAPUS: jadwal pengajar ini tetap ada, kolom pengajarnya menjadi kosong (FK ON DELETE SET NULL)
    public function destroy(Pengajar $pengajar): RedirectResponse
    {
        try {
            $pengajar->delete();
            $pesan = ['success', 'Pengajar berhasil dihapus.'];
        } catch (QueryException $e) {
            $pesan = ['error', 'Pengajar gagal dihapus.'];
        }

        return redirect()->route('pengajar.index')->with(...$pesan);
    }
}
