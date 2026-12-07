<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Modul KRS & Input Nilai.
 *
 * Tabel `krs` memakai primary key gabungan (nim, kode_mk, semester) tanpa
 * kolom id, jadi memakai Query Builder lebih aman daripada Eloquent
 * (Eloquent tidak mendukung composite key).
 */
class KrsController extends Controller
{
    private const SEMESTER_REGEX = '/^\d{4}\/\d{4} (Ganjil|Genap)$/';

    /**
     * Halaman KRS: pilih mahasiswa + semester, lihat KRS, tambah MK.
     */
    public function index(Request $request)
    {
        $maxSks = config('akademik.max_sks');

        $mahasiswa = DB::table('mahasiswa')->orderBy('nim')->get();
        $semesterList = $this->semesterOptions();

        $nim = $request->query('nim');
        $semester = $request->query('semester', config('akademik.semester_aktif'));

        $selected = $nim
            ? DB::table('mahasiswa')->where('nim', $nim)->first()
            : null;

        $krs = collect();
        $available = collect();
        $totalSks = 0;

        if ($selected) {
            $krs = $this->krsRows($selected->nim, $semester);
            $totalSks = (int) $krs->sum('sks');

            $available = DB::table('matakuliah as m')
                ->join('dosen as d', 'd.nidn', '=', 'm.nidn')
                ->whereNotIn('m.kode_mk', $krs->pluck('kode_mk')->all())
                ->orderBy('m.kode_mk')
                ->get(['m.kode_mk', 'm.nama_mk', 'm.sks', 'd.nama_dosen']);
        }

        return view('krs.index', compact(
            'mahasiswa', 'semesterList', 'selected', 'semester',
            'krs', 'available', 'totalSks', 'maxSks'
        ));
    }

    /**
     * Tambah mata kuliah ke KRS.
     * Aturan: tidak boleh duplikat dalam semester yang sama,
     * total SKS tidak boleh melebihi batas, nilai awal = NULL.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nim'      => ['required', 'exists:mahasiswa,nim'],
            'kode_mk'  => ['required', 'exists:matakuliah,kode_mk'],
            'semester' => ['required', 'regex:'.self::SEMESTER_REGEX],
        ], [
            'kode_mk.required' => 'Pilih mata kuliah terlebih dahulu.',
            'kode_mk.exists'   => 'Mata kuliah tidak ditemukan.',
            'semester.regex'   => 'Format semester tidak valid.',
        ]);

        $maxSks = config('akademik.max_sks');

        try {
            DB::transaction(function () use ($data, $maxSks) {
                // Kunci baris KRS mahasiswa pada semester ini supaya dua
                // permintaan bersamaan tidak sama-sama lolos cek SKS.
                $current = DB::table('krs as k')
                    ->join('matakuliah as m', 'm.kode_mk', '=', 'k.kode_mk')
                    ->where('k.nim', $data['nim'])
                    ->where('k.semester', $data['semester'])
                    ->lockForUpdate()
                    ->get(['k.kode_mk', 'm.sks']);

                if ($current->contains('kode_mk', $data['kode_mk'])) {
                    throw ValidationException::withMessages([
                        'kode_mk' => 'Mata kuliah ini sudah diambil pada semester yang sama.',
                    ]);
                }

                $sksBaru = (int) DB::table('matakuliah')
                    ->where('kode_mk', $data['kode_mk'])
                    ->value('sks');
                $total = (int) $current->sum('sks') + $sksBaru;

                if ($total > $maxSks) {
                    throw ValidationException::withMessages([
                        'kode_mk' => "Total SKS menjadi {$total}, melebihi batas {$maxSks} SKS per semester.",
                    ]);
                }

                DB::table('krs')->insert([
                    'nim'         => $data['nim'],
                    'kode_mk'     => $data['kode_mk'],
                    'semester'    => $data['semester'],
                    'nilai_angka' => null, // nilai awal harus NULL
                ]);
            });
        } catch (ValidationException $e) {
            return $this->back($data['nim'], $data['semester'])
                ->withErrors($e->errors())
                ->withInput();
        }

        return $this->back($data['nim'], $data['semester'])
            ->with('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    /**
     * Input / ubah nilai. Kosongkan input untuk mengembalikan nilai ke NULL.
     */
    public function updateNilai(Request $request): RedirectResponse
    {
        // Izinkan koma desimal (85,5) dari keyboard Indonesia.
        if (is_string($request->input('nilai_angka'))) {
            $request->merge([
                'nilai_angka' => str_replace(',', '.', trim($request->input('nilai_angka'))),
            ]);
        }

        $data = $request->validate([
            'nim'         => ['required', 'string'],
            'kode_mk'     => ['required', 'string'],
            'semester'    => ['required', 'regex:'.self::SEMESTER_REGEX],
            'nilai_angka' => ['nullable', 'numeric', 'between:0,100'],
        ], [
            'nilai_angka.numeric' => 'Nilai harus berupa angka.',
            'nilai_angka.between' => 'Nilai harus antara 0 sampai 100.',
        ]);

        $updated = DB::table('krs')
            ->where('nim', $data['nim'])
            ->where('kode_mk', $data['kode_mk'])
            ->where('semester', $data['semester'])
            ->update(['nilai_angka' => $data['nilai_angka'] ?? null]);

        // update() mengembalikan 0 bila nilai sama dengan sebelumnya,
        // jadi cek keberadaan barisnya secara terpisah.
        $exists = $updated > 0 || DB::table('krs')
            ->where('nim', $data['nim'])
            ->where('kode_mk', $data['kode_mk'])
            ->where('semester', $data['semester'])
            ->exists();

        if (! $exists) {
            return $this->back($data['nim'], $data['semester'])
                ->withErrors(['nilai' => 'Data KRS tidak ditemukan.']);
        }

        return $this->back($data['nim'], $data['semester'])
            ->with('success', 'Nilai berhasil disimpan.');
    }

    /**
     * Hapus satu mata kuliah dari KRS.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nim'      => ['required', 'string'],
            'kode_mk'  => ['required', 'string'],
            'semester' => ['required', 'regex:'.self::SEMESTER_REGEX],
        ]);

        $deleted = DB::table('krs')
            ->where('nim', $data['nim'])
            ->where('kode_mk', $data['kode_mk'])
            ->where('semester', $data['semester'])
            ->delete();

        return $this->back($data['nim'], $data['semester'])->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Mata kuliah dihapus dari KRS.' : 'Data KRS tidak ditemukan.'
        );
    }

    // ---------------------------------------------------------------------

    private function krsRows(string $nim, string $semester)
    {
        return DB::table('krs as k')
            ->join('matakuliah as m', 'm.kode_mk', '=', 'k.kode_mk')
            ->join('dosen as d', 'd.nidn', '=', 'm.nidn')
            ->where('k.nim', $nim)
            ->where('k.semester', $semester)
            ->orderBy('k.kode_mk')
            ->get([
                'k.nim', 'k.kode_mk', 'k.semester', 'k.nilai_angka',
                'm.nama_mk', 'm.sks', 'd.nama_dosen',
            ]);
    }

    private function back(string $nim, string $semester): RedirectResponse
    {
        return redirect()->route('krs.index', ['nim' => $nim, 'semester' => $semester]);
    }

    /**
     * Daftar semester untuk dropdown: gabungan semester yang sudah ada di
     * tabel krs dan semester hasil generate (2023/2024 s.d. 2027/2028),
     * diurutkan dari yang terbaru.
     */
    private function semesterOptions(): array
    {
        $list = DB::table('krs')->distinct()->pluck('semester')->all();

        for ($y = 2023; $y <= 2027; $y++) {
            $list[] = "{$y}/".($y + 1).' Ganjil';
            $list[] = "{$y}/".($y + 1).' Genap';
        }
        $list[] = config('akademik.semester_aktif');

        $list = array_values(array_unique($list));

        $key = function (string $s): int {
            if (! preg_match('/^(\d{4})\/\d{4} (Ganjil|Genap)$/', $s, $m)) {
                return 0;
            }
            return ((int) $m[1]) * 10 + ($m[2] === 'Ganjil' ? 1 : 2);
        };

        usort($list, fn ($a, $b) => $key($b) <=> $key($a));

        return $list;
    }
}
