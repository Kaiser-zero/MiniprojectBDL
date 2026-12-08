<?php

namespace App\Http\Controllers;

use App\Queries\AkademikQuery;
use App\Support\Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Modul Akademik Mahasiswa (Anggota 3): Profil Akademik, KRS per semester,
 * dan Transkrip. Query ada di App\Queries\AkademikQuery.
 */
class AkademikMhsController extends Controller
{
    public function __construct(private readonly AkademikQuery $query) {}

    /* ---------------------------------------------------------------
     | Pencarian mahasiswa (dipakai menu Profil Akademik & Transkrip)
     * ------------------------------------------------------------- */

    public function cariProfil(Request $request)
    {
        return $this->halamanCari($request, 'Profil Akademik', 'akademik.profil', 'akademik.profil.show');
    }

    public function cariTranskrip(Request $request)
    {
        return $this->halamanCari($request, 'Transkrip', 'akademik.transkrip', 'akademik.transkrip.show');
    }

    private function halamanCari(Request $request, string $judul, string $routeCari, string $routeTujuan)
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:60'],
        ], [
            'q.max' => 'Kata kunci pencarian maksimal 60 karakter.',
            'q.string' => 'Kata kunci pencarian tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->view('akademik.cari', [
                'judul' => $judul, 'routeCari' => $routeCari, 'routeTujuan' => $routeTujuan,
                'kata' => '', 'hasil' => [], 'galat' => $validator->errors()->first('q'),
            ], 422);
        }

        $kata = trim((string) ($request->query('q', '')));

        return view('akademik.cari', [
            'judul' => $judul,
            'routeCari' => $routeCari,
            'routeTujuan' => $routeTujuan,
            'kata' => $kata,
            'hasil' => $this->query->cariMahasiswa($kata),
            'galat' => null,
        ]);
    }

    private function nimTidakDitemukan(string $nim, string $judul, string $routeCari, string $routeTujuan)
    {
        return response()->view('akademik.cari', [
            'judul' => $judul, 'routeCari' => $routeCari, 'routeTujuan' => $routeTujuan,
            'kata' => '', 'hasil' => $this->query->cariMahasiswa(''),
            'galat' => 'Mahasiswa dengan NIM "'.$nim.'" tidak ditemukan. Silakan cari kembali atau pilih dari daftar.',
        ], 404);
    }

    /* ---------------------------------------------------------------
     | Profil Akademik + KRS per semester
     * ------------------------------------------------------------- */

    public function profil(Request $request, string $nim)
    {
        $mhs = $this->query->profil($nim);
        if (! $mhs) {
            return $this->nimTidakDitemukan($nim, 'Profil Akademik', 'akademik.profil', 'akademik.profil.show');
        }

        $daftarTahun = $this->query->daftarTahunAjaran($nim);
        $terakhir = $this->query->periodeTerakhir($nim);

        // Filter: valid hanya jika formatnya benar; selain itu pakai periode terbaru.
        $filter = Validator::make($request->query(), [
            'tahun_ajaran' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => ['required', 'in:Ganjil,Genap'],
        ]);

        $peringatan = null;
        if ($filter->passes()) {
            $tahun = $request->query('tahun_ajaran');
            $semester = $request->query('semester');
        } else {
            $tahun = $terakhir->tahun_ajaran ?? null;
            $semester = $terakhir->semester ?? null;
            if ($request->hasAny(['tahun_ajaran', 'semester'])) {
                $peringatan = 'Pilihan tahun ajaran/semester tidak valid. Menampilkan periode terbaru.';
            }
        }

        $krs = [];
        $totalMk = 0;
        $totalSks = 0;
        $rataSemester = null;
        $rataKeseluruhan = null;

        if ($tahun !== null) {
            $krs = $this->query->krsSemester($nim, $tahun, $semester);
            foreach ($krs as $baris) {
                $baris->nilai_tampil = Nilai::tampil($baris->nilai_angka);
                $baris->huruf = Nilai::huruf($baris->nilai_angka);
            }

            // Soal 2e
            $total = $this->query->totalSksSemester($nim, $tahun, $semester);
            $totalMk = (int) ($total->total_mk ?? 0);
            $totalSks = (int) ($total->total_sks ?? 0);

            // Soal 2i
            $rataSemester = $this->query->rataTertimbangSemester($nim, $tahun, $semester);
            $rataKeseluruhan = $this->query->rataTertimbangKeseluruhan($nim);
        }

        return view('akademik.profil', [
            'mhs' => $mhs,
            'daftarTahun' => $daftarTahun,
            'tahun' => $tahun,
            'semester' => $semester,
            'krs' => $krs,
            'totalMk' => $totalMk,
            'totalSks' => $totalSks,
            'rataSemester' => $rataSemester,
            'rataKeseluruhan' => $rataKeseluruhan,
            'peringatan' => $peringatan,
        ]);
    }

    /* ---------------------------------------------------------------
     | Transkrip (seluruh semester) + cetak
     * ------------------------------------------------------------- */

    public function transkrip(string $nim)
    {
        $mhs = $this->query->profil($nim);
        if (! $mhs) {
            return $this->nimTidakDitemukan($nim, 'Transkrip', 'akademik.transkrip', 'akademik.transkrip.show');
        }

        $baris = $this->query->transkrip($nim);

        // Ringkasan per semester dari query (Soal 2e & 2i), dikunci "tahun|semester".
        $sksSemester = [];
        foreach ($this->query->totalSksPerSemester($nim) as $r) {
            $sksSemester[$r->tahun_ajaran.'|'.$r->semester] = $r;
        }
        $rataSemester = [];
        foreach ($this->query->rataTertimbangPerSemester($nim) as $r) {
            $rataSemester[$r->tahun_ajaran.'|'.$r->semester] = $r;
        }

        // Kelompokkan baris per tahun ajaran + semester (urutan sudah dari SQL).
        $grup = [];
        $nomor = 0;
        foreach ($baris as $b) {
            $kunci = $b->tahun_ajaran.'|'.$b->semester;
            if (! isset($grup[$kunci])) {
                $grup[$kunci] = [
                    'tahun_ajaran' => $b->tahun_ajaran,
                    'semester' => $b->semester,
                    'baris' => [],
                    'total_mk' => (int) ($sksSemester[$kunci]->total_mk ?? 0),
                    'total_sks' => (int) ($sksSemester[$kunci]->total_sks ?? 0),
                    'rata' => $rataSemester[$kunci] ?? null,
                ];
            }
            $b->nomor = ++$nomor;
            $b->nilai_tampil = Nilai::tampil($b->nilai_angka);
            $b->huruf = Nilai::huruf($b->nilai_angka);
            $grup[$kunci]['baris'][] = $b;
        }

        $total = $this->query->totalSksKeseluruhan($nim);

        return view('akademik.transkrip', [
            'mhs' => $mhs,
            'grup' => array_values($grup),
            'totalMk' => (int) ($total->total_mk ?? 0),
            'totalSks' => (int) ($total->total_sks ?? 0),
            'rataKeseluruhan' => $this->query->rataTertimbangKeseluruhan($nim),
        ]);
    }
}
