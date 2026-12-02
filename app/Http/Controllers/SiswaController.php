<?php

namespace App\Http\Controllers;

use App\Http\Requests\SiswaRequest;
use App\Models\Siswa;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiswaController extends Controller
{
    // TAMPIL + CARI
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        // Eloquent memakai PDO parameter binding (prepared statements).
        $siswa = Siswa::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $like = '%' . addcslashes($cari, '%_\\') . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('nama', 'like', $like)
                      ->orWhere('email', 'like', $like)
                      ->orWhere('telepon', 'like', $like);
                });
            })
            ->orderBy('nama')
            ->get();

        return view('siswa.index', compact('siswa', 'cari'));
    }

    // TAMBAH
    public function create(): View
    {
        return view('siswa.form', ['siswa' => new Siswa()]);
    }

    public function store(SiswaRequest $request): RedirectResponse
    {
        Siswa::create($request->validated());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // UBAH
    public function edit(Siswa $siswa): View
    {
        return view('siswa.form', compact('siswa'));
    }

    public function update(SiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        $siswa->update($request->validated());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diubah.');
    }

    // HAPUS (pendaftaran milik siswa ikut terhapus oleh FK ON DELETE CASCADE)
    public function destroy(Siswa $siswa): RedirectResponse
    {
        try {
            $siswa->delete();
            $pesan = ['success', 'Data siswa berhasil dihapus.'];
        } catch (QueryException $e) {
            $pesan = ['error', 'Data siswa gagal dihapus.'];
        }

        return redirect()->route('siswa.index')->with(...$pesan);
    }
}
