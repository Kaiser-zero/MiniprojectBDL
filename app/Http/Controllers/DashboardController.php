<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Matakuliah;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Ringkasan jumlah data
        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahDosen = Dosen::count();
        $jumlahMatakuliah = Matakuliah::count();

        // Grafik jumlah mahasiswa berdasarkan prodi
        $mahasiswaPerProdi = Mahasiswa::select(
                'prodi',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('prodi')
            ->orderBy('prodi')
            ->get();

        // Daftar mata kuliah beserta dosen pengampu
        $matakuliah = Matakuliah::with('dosen')
            ->orderBy('kode_mk')
            ->get();

        // Dosen yang mengampu minimal 2 mata kuliah
        $bebanMengajar = Dosen::withCount('matakuliah')
            ->with('matakuliah')
            ->having('matakuliah_count', '>=', 2)
            ->orderByDesc('matakuliah_count')
            ->get();

        return view('dashboard.index', compact(
            'jumlahMahasiswa',
            'jumlahDosen',
            'jumlahMatakuliah',
            'mahasiswaPerProdi',
            'matakuliah',
            'bebanMengajar'
        ));
    }
}
