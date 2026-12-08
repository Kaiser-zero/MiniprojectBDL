<?php

namespace App\Queries;

use Illuminate\Support\Facades\DB;

class AkademikQuery
{
    /**
     * Format kolom krs.semester:
     * 2025/2026 Ganjil
     * 2025/2026 Genap
     */

    private const TAHUN_SQL = "SUBSTRING_INDEX(k.semester, ' ', 1)";
    private const SEMESTER_SQL = "SUBSTRING_INDEX(k.semester, ' ', -1)";

    public function cariMahasiswa(string $kata, int $batas = 50): array
    {
        $pola = '%'.addcslashes($kata, '\\%_').'%';

        return DB::select(
            'SELECT nim, nama, angkatan, prodi AS nama_prodi
             FROM mahasiswa
             WHERE nim LIKE ? OR nama LIKE ?
             ORDER BY nim
             LIMIT '.(int) $batas,
            [$pola, $pola]
        );
    }

    public function profil(string $nim): ?object
    {
        return DB::selectOne(
            'SELECT
                nim,
                nama,
                angkatan,
                prodi AS nama_prodi
             FROM mahasiswa
             WHERE nim = ?',
            [$nim]
        );
    }

    public function daftarTahunAjaran(string $nim): array
    {
        return array_column(DB::select(
            'SELECT DISTINCT '.self::TAHUN_SQL.' AS tahun_ajaran
             FROM krs k
             WHERE k.nim = ?
             ORDER BY tahun_ajaran DESC',
            [$nim]
        ), 'tahun_ajaran');
    }

    public function periodeTerakhir(string $nim): ?object
    {
        return DB::selectOne(
            'SELECT
                '.self::TAHUN_SQL.' AS tahun_ajaran,
                '.self::SEMESTER_SQL.' AS semester
             FROM krs k
             WHERE k.nim = ?
             ORDER BY
                tahun_ajaran DESC,
                CASE '.self::SEMESTER_SQL.'
                    WHEN "Genap" THEN 2
                    WHEN "Ganjil" THEN 1
                    ELSE 0
                END DESC
             LIMIT 1',
            [$nim]
        );
    }

    public function krsSemester(
        string $nim,
        string $tahunAjaran,
        string $semester
    ): array {
        return DB::select(
            'SELECT
                k.kode_mk,
                mk.nama_mk,
                mk.sks,
                k.nilai_angka
             FROM krs k
             JOIN matakuliah mk
                ON k.kode_mk = mk.kode_mk
             WHERE k.nim = ?
               AND '.self::TAHUN_SQL.' = ?
               AND '.self::SEMESTER_SQL.' = ?
             ORDER BY k.kode_mk',
            [$nim, $tahunAjaran, $semester]
        );
    }

    // Soal 2e: Total MK dan SKS satu semester.
    public function totalSksSemester(
        string $nim,
        string $tahunAjaran,
        string $semester
    ): ?object {
        return DB::selectOne(
            'SELECT
                k.nim,
                COUNT(*) AS total_mk,
                SUM(mk.sks) AS total_sks
             FROM krs k
             JOIN matakuliah mk
                ON k.kode_mk = mk.kode_mk
             WHERE k.nim = ?
               AND '.self::TAHUN_SQL.' = ?
               AND '.self::SEMESTER_SQL.' = ?
             GROUP BY k.nim',
            [$nim, $tahunAjaran, $semester]
        );
    }

    // Soal 2e: Total MK dan SKS setiap semester.
    public function totalSksPerSemester(string $nim): array
    {
        return DB::select(
            'SELECT
                '.self::TAHUN_SQL.' AS tahun_ajaran,
                '.self::SEMESTER_SQL.' AS semester,
                COUNT(*) AS total_mk,
                SUM(mk.sks) AS total_sks
             FROM krs k
             JOIN matakuliah mk
                ON k.kode_mk = mk.kode_mk
             WHERE k.nim = ?
             GROUP BY k.semester
             ORDER BY k.semester',
            [$nim]
        );
    }

    public function totalSksKeseluruhan(string $nim): ?object
    {
        return DB::selectOne(
            'SELECT
                COUNT(*) AS total_mk,
                SUM(mk.sks) AS total_sks
             FROM krs k
             JOIN matakuliah mk
                ON k.kode_mk = mk.kode_mk
             WHERE k.nim = ?',
            [$nim]
        );
    }

    // Soal 2i: Rata-rata tertimbang SKS satu semester.
    public function rataTertimbangSemester(
        string $nim,
        string $tahunAjaran,
        string $semester
    ): ?object {
        return DB::selectOne(
            'SELECT
                SUM(k.nilai_angka * mk.sks) AS total_bobot,
                SUM(mk.sks) AS sks_dinilai,
                SUM(k.nilai_angka * mk.sks) /
                NULLIF(SUM(mk.sks), 0) AS rata_rata_tertimbang
             FROM krs k
             JOIN matakuliah mk
                ON k.kode_mk = mk.kode_mk
             WHERE k.nim = ?
               AND '.self::TAHUN_SQL.' = ?
               AND '.self::SEMESTER_SQL.' = ?
               AND k.nilai_angka IS NOT NULL',
            [$nim, $tahunAjaran, $semester]
        );
    }

    // Soal 2i: Rata-rata tertimbang seluruh riwayat.
    public function rataTertimbangKeseluruhan(string $nim): ?object
    {
        return DB::selectOne(
            'SELECT
                SUM(k.nilai_angka * mk.sks) AS total_bobot,
                SUM(mk.sks) AS sks_dinilai,
                SUM(k.nilai_angka * mk.sks) /
                NULLIF(SUM(mk.sks), 0) AS rata_rata_tertimbang
             FROM krs k
             JOIN matakuliah mk
                ON k.kode_mk = mk.kode_mk
             WHERE k.nim = ?
               AND k.nilai_angka IS NOT NULL',
            [$nim]
        );
    }

    // Soal 2i: Rata-rata tertimbang setiap semester.
    public function rataTertimbangPerSemester(string $nim): array
    {
        return DB::select(
            'SELECT
                '.self::TAHUN_SQL.' AS tahun_ajaran,
                '.self::SEMESTER_SQL.' AS semester,
                SUM(k.nilai_angka * mk.sks) AS total_bobot,
                SUM(mk.sks) AS sks_dinilai,
                SUM(k.nilai_angka * mk.sks) /
                NULLIF(SUM(mk.sks), 0) AS rata_rata_tertimbang
             FROM krs k
             JOIN matakuliah mk
                ON k.kode_mk = mk.kode_mk
             WHERE k.nim = ?
               AND k.nilai_angka IS NOT NULL
             GROUP BY k.semester
             ORDER BY k.semester',
            [$nim]
        );
    }

    // Seluruh riwayat KRS untuk transkrip.
    public function transkrip(string $nim): array
    {
        return DB::select(
            'SELECT
                '.self::TAHUN_SQL.' AS tahun_ajaran,
                '.self::SEMESTER_SQL.' AS semester,
                k.kode_mk,
                mk.nama_mk,
                mk.sks,
                k.nilai_angka
             FROM krs k
             JOIN matakuliah mk
                ON k.kode_mk = mk.kode_mk
             WHERE k.nim = ?
             ORDER BY
                tahun_ajaran,
                CASE '.self::SEMESTER_SQL.'
                    WHEN "Ganjil" THEN 1
                    WHEN "Genap" THEN 2
                    ELSE 0
                END,
                k.kode_mk',
            [$nim]
        );
    }
}
