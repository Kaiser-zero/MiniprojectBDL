<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class MatakuliahController extends Controller
{
    public function index()
    {
        $matakuliah = Matakuliah::with('dosen')
            ->orderBy('kode_mk', 'asc')
            ->get();

        return view('matakuliah.index', compact('matakuliah'));
    }

    public function create()
    {
        $dosen = Dosen::orderBy('nama_dosen')->get();

        return view('matakuliah.create', compact('dosen'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mk' => 'required|string|size:7|unique:matakuliah,kode_mk',
            'nama_mk' => 'required|string|max:60',
            'sks' => 'required|integer|min:1|max:255',
            'nidn' => 'required|string|exists:dosen,nidn',
        ]);

        Matakuliah::create($validated);

        return redirect()
            ->route('matakuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(string $kode_mk)
    {
        $matakuliah = Matakuliah::findOrFail($kode_mk);
        $dosen = Dosen::orderBy('nama_dosen')->get();

        return view('matakuliah.edit', compact('matakuliah', 'dosen'));
    }

    public function update(Request $request, string $kode_mk)
    {
        $matakuliah = Matakuliah::findOrFail($kode_mk);

        $validated = $request->validate([
            'kode_mk' => [
                'required',
                'string',
                'size:7',
                Rule::unique('matakuliah', 'kode_mk')
                    ->ignore($matakuliah->kode_mk, 'kode_mk'),
            ],
            'nama_mk' => 'required|string|max:60',
            'sks' => 'required|integer|min:1|max:255',
            'nidn' => 'required|string|exists:dosen,nidn',
        ]);

        $matakuliah->update($validated);

        return redirect()
            ->route('matakuliah.index')
            ->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(string $kode_mk)
    {
        $matakuliah = Matakuliah::findOrFail($kode_mk);

        if (DB::table('krs')->where('kode_mk', $kode_mk)->exists()) {
            return redirect()
                ->route('matakuliah.index')
                ->with(
                    'error',
                    'Mata kuliah tidak dapat dihapus karena masih digunakan dalam KRS.'
                );
        }

        $matakuliah->delete();

        return redirect()
            ->route('matakuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
