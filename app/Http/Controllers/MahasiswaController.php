<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan seluruh data mahasiswa
    public function index()
    {
        $mahasiswa = Mahasiswa::orderBy('nim', 'asc')->get();

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    // Menampilkan form tambah mahasiswa
    public function create()
    {
        return view('mahasiswa.create');
    }

    // Menyimpan mahasiswa baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|size:9|unique:mahasiswa,nim',
            'nama' => 'required|string|max:60',
            'prodi' => 'required|string|max:50',
            'angkatan' => 'required|integer|digits:4',
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.size' => 'NIM harus terdiri dari 9 digit.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nama.required' => 'Nama wajib diisi.',
            'prodi.required' => 'Program studi wajib diisi.',
            'angkatan.required' => 'Angkatan wajib diisi.',
            'angkatan.digits' => 'Angkatan harus berupa tahun 4 digit.',
        ]);

        Mahasiswa::create($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    // Menampilkan form edit mahasiswa
    public function edit($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);

        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // Memperbarui data mahasiswa
    public function update(Request $request, $nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);

        $validated = $request->validate([
            'nim' => 'required|string|size:9|unique:mahasiswa,nim,' . $mahasiswa->nim . ',nim',
            'nama' => 'required|string|max:60',
            'prodi' => 'required|string|max:50',
            'angkatan' => 'required|integer|digits:4',
        ]);

        $mahasiswa->update($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    // Menghapus data mahasiswa
    public function destroy($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);

        // Periksa apakah mahasiswa masih memiliki KRS
        $memilikiKrs = \Illuminate\Support\Facades\DB::table('krs')
            ->where('nim', $nim)
            ->exists();

        if ($memilikiKrs) {
            return redirect()
                ->route('mahasiswa.index')
                ->with('error', 'Mahasiswa tidak dapat dihapus karena masih memiliki data KRS.');
        }

        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
