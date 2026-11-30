<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Prodi;

class MahasiswaController extends Controller
{
    // Menampilkan seluruh data mahasiswa
    public function index()
    {
        $title = 'Data Mahasiswa';

        $dataMahasiswa = Mahasiswa::with('prodi')
            ->orderBy('nim_mahasiswa', 'asc')
            ->get();

        return view('mahasiswa.index', compact(
            'title',
            'dataMahasiswa'
        ));
    }

    // Menampilkan form tambah mahasiswa
    public function create()
    {
        $title = 'Tambah Mahasiswa';

        $dataProdi = Prodi::all();

        return view('mahasiswa.create', compact(
            'title',
            'dataProdi'
        ));
    }

    // Menyimpan data mahasiswa
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim_mahasiswa' => 'required|integer|unique:mahasiswa,nim_mahasiswa',
            'nama_mahasiswa' => 'required|string|max:100',
            'angkatan_mahasiswa' => 'required|integer|min:2000|max:2100',
            'kd_prodi' => 'required|exists:prodi,kd_prodi',
        ]);

        Mahasiswa::create($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    // Menampilkan detail mahasiswa
    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    // Menampilkan form edit mahasiswa
    public function edit(Mahasiswa $mahasiswa)
    {
        $title = 'Edit Mahasiswa';

        $dataProdi = Prodi::all();

        return view('mahasiswa.edit', compact(
            'title',
            'mahasiswa',
            'dataProdi'
        ));
    }

    // Memperbarui data mahasiswa
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim_mahasiswa' => 'required|integer|unique:mahasiswa,nim_mahasiswa,' . $mahasiswa->nim_mahasiswa . ',nim_mahasiswa',
            'nama_mahasiswa' => 'required|string|max:100',
            'angkatan_mahasiswa' => 'required|integer|min:2000|max:2100',
            'kd_prodi' => 'required|exists:prodi,kd_prodi',
        ]);

        $mahasiswa->update($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    // Menghapus data mahasiswa
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
