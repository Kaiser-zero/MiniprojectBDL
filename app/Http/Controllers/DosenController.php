<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::orderBy('nidn', 'asc')->get();

        return view('dosen.index', compact('dosen'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn' => 'required|string|size:10|unique:dosen,nidn',
            'nama_dosen' => 'required|string|max:60',
            'email' => 'nullable|email|max:60',
        ]);

        Dosen::create($validated);

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit(string $nidn)
    {
        $dosen = Dosen::findOrFail($nidn);

        return view('dosen.edit', compact('dosen'));
    }

    public function update(Request $request, string $nidn)
    {
        $dosen = Dosen::findOrFail($nidn);

        $validated = $request->validate([
            'nidn' => [
                'required',
                'string',
                'size:10',
                Rule::unique('dosen', 'nidn')->ignore(
                    $dosen->nidn,
                    'nidn'
                ),
            ],
            'nama_dosen' => 'required|string|max:60',
            'email' => 'nullable|email|max:60',
        ]);

        $dosen->update($validated);

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(string $nidn)
    {
        $dosen = Dosen::findOrFail($nidn);

        // Cegah penghapusan dosen yang masih mengampu MK
        if ($dosen->matakuliah()->exists()) {
            return redirect()
                ->route('dosen.index')
                ->with(
                    'error',
                    'Dosen tidak dapat dihapus karena masih mengampu mata kuliah.'
                );
        }

        $dosen->delete();

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}
