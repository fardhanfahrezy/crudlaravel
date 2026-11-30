<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdiController extends Controller
{
    public function index(): View
    {
        $title = 'Data Program Studi';

        $dataProdi = Prodi::orderBy('kd_prodi', 'asc')->get();

        return view('prodi.index', compact('title', 'dataProdi'));
    }

    public function create(): View
    {
        $title = 'Tambah Program Studi';

        return view('prodi.create', compact('title'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kd_prodi' => 'required|string|max:5|unique:prodi,kd_prodi',
            'nama_prodi' => 'required|string|max:100',
        ]);

        Prodi::create($validated);

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Data program studi berhasil ditambahkan.');
    }

    public function show(Prodi $prodi): View
    {
        $title = 'Detail Program Studi';

        return view('prodi.show', compact('title', 'prodi'));
    }

    public function edit(Prodi $prodi): View
    {
        $title = 'Edit Program Studi';

        return view('prodi.edit', compact('title', 'prodi'));
    }

    public function update(Request $request, Prodi $prodi): RedirectResponse
    {
        $validated = $request->validate([
            'kd_prodi' => 'required|string|max:5|unique:prodi,kd_prodi,'.$prodi->kd_prodi.',kd_prodi',
            'nama_prodi' => 'required|string|max:100',
        ]);

        $prodi->update($validated);

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Data program studi berhasil diperbarui.');
    }

    public function destroy(Prodi $prodi): RedirectResponse
    {
        if ($prodi->mahasiswa()->exists()) {
            return redirect()
                ->route('prodi.index')
                ->with('error', 'Program studi tidak dapat dihapus karena masih memiliki data mahasiswa.');
        }

        $prodi->delete();

        return redirect()
            ->route('prodi.index')
            ->with('success', 'Data program studi berhasil dihapus.');
    }
}
