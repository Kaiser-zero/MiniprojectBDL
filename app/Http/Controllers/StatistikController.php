<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // 1. MENGAMBIL DAFTAR FILTER
        // ==========================================

        // Mengambil daftar semester yang tersedia.
        $semesterList = DB::select("
            SELECT DISTINCT semester
            FROM krs
            ORDER BY semester DESC
        ");

        // Mengambil daftar mata kuliah.
        $mataKuliah = DB::select("
            SELECT kode_mk, nama_mk
            FROM matakuliah
            ORDER BY nama_mk ASC
        ");

        // Mengambil daftar angkatan mahasiswa.
        $angkatanList = DB::select("
            SELECT DISTINCT angkatan
            FROM mahasiswa
            ORDER BY angkatan DESC
        ");

        // Menggunakan semester pertama sebagai default.
        $semesterDefault = !empty($semesterList)
            ? $semesterList[0]->semester
            : null;

        $semester = $request->input('semester', $semesterDefault);
        $kodeMk = $request->input('kode_mk');
        $angkatan = $request->input('angkatan');


        // ==========================================
        // 2. RATA-RATA NILAI SETIAP MATA KULIAH
        // Menggunakan AVG() dan ROUND()
        // ==========================================

        $rataRata = DB::select("
            SELECT
                mk.kode_mk,
                mk.nama_mk,
                ROUND(AVG(k.nilai_angka), 2) AS rata_rata
            FROM matakuliah mk
            LEFT JOIN krs k
                ON mk.kode_mk = k.kode_mk
                AND k.semester = ?
            WHERE (? IS NULL OR mk.kode_mk = ?)
            GROUP BY mk.kode_mk, mk.nama_mk
            ORDER BY rata_rata DESC
        ", [
            $semester,
            $kodeMk,
            $kodeMk
        ]);


        // ==========================================
        // 3. JUMLAH PESERTA BERDASARKAN ANGKATAN
        // Menggunakan JOIN dan COUNT()
        // ==========================================

        $peserta = DB::select("
            SELECT
                mk.kode_mk,
                mk.nama_mk,
                m.angkatan,
                COUNT(DISTINCT k.nim) AS jumlah_peserta
            FROM krs k
            JOIN mahasiswa m
                ON k.nim = m.nim
            JOIN matakuliah mk
                ON k.kode_mk = mk.kode_mk
            WHERE k.semester = ?
                AND (? IS NULL OR k.kode_mk = ?)
                AND (? IS NULL OR m.angkatan = ?)
            GROUP BY
                mk.kode_mk,
                mk.nama_mk,
                m.angkatan
            ORDER BY
                mk.nama_mk ASC,
                m.angkatan ASC
        ", [
            $semester,
            $kodeMk,
            $kodeMk,
            $angkatan,
            $angkatan
        ]);


        // ==========================================
        // 4. NILAI TERTINGGI, TERENDAH, DAN PESERTA
        // Menggunakan MAX(), MIN(), COUNT()
        // ==========================================

        $statistikNilai = DB::select("
            SELECT
                mk.kode_mk,
                mk.nama_mk,
                COUNT(k.nim) AS jumlah_peserta,
                MAX(k.nilai_angka) AS nilai_tertinggi,
                MIN(k.nilai_angka) AS nilai_terendah
            FROM matakuliah mk
            LEFT JOIN krs k
                ON mk.kode_mk = k.kode_mk
                AND k.semester = ?
            WHERE (? IS NULL OR mk.kode_mk = ?)
            GROUP BY mk.kode_mk, mk.nama_mk
            ORDER BY mk.nama_mk ASC
        ", [
            $semester,
            $kodeMk,
            $kodeMk
        ]);


        // ==========================================
        // 5. MATA KULIAH TANPA PESERTA
        // Menggunakan LEFT JOIN
        // ==========================================

        $tanpaPeserta = DB::select("
            SELECT
                mk.kode_mk,
                mk.nama_mk,
                mk.sks
            FROM matakuliah mk
            LEFT JOIN krs k
                ON mk.kode_mk = k.kode_mk
                AND k.semester = ?
            WHERE k.kode_mk IS NULL
            ORDER BY mk.nama_mk ASC
        ", [
            $semester
        ]);


        // ==========================================
        // 6. JUMLAH MAHASISWA TIDAK LULUS
        // Menggunakan COUNT() dan HAVING
        // Nilai tidak lulus: di bawah 55
        // ==========================================

        $tidakLulus = DB::select("
            SELECT
                mk.kode_mk,
                mk.nama_mk,
                COUNT(CASE
                    WHEN k.nilai_angka < 55 THEN 1
                END) AS jumlah_tidak_lulus
            FROM matakuliah mk
            JOIN krs k
                ON mk.kode_mk = k.kode_mk
            WHERE k.semester = ?
            GROUP BY mk.kode_mk, mk.nama_mk
            HAVING COUNT(CASE
                WHEN k.nilai_angka < 55 THEN 1
            END) > 0
            ORDER BY jumlah_tidak_lulus DESC
        ", [
            $semester
        ]);


        // ==========================================
        // 7. MENGIRIM DATA KE HALAMAN STATISTIK
        // ==========================================

        return view('statistik.index', compact(
            'semester',
            'kodeMk',
            'angkatan',
            'rataRata',
            'peserta',
            'statistikNilai',
            'tanpaPeserta',
            'tidakLulus',
            'mataKuliah',
            'angkatanList',
            'semesterList'
        ));
    }
}