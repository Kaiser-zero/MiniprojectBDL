<?php

namespace App\Support;

/**
 * Helper tampilan nilai. Tidak mengakses database dan tidak mengubah nilai asli.
 * Aturan konversi dibaca dari config/nilai.php.
 */
final class Nilai
{
    /** Nilai angka -> huruf. NULL tetap '-' (bukan 0 / E). */
    public static function huruf(null|int|float|string $angka): string
    {
        if ($angka === null || $angka === '') {
            return config('nilai.kosong', '-');
        }

        $angka = (float) $angka;

        foreach (config('nilai.skala', []) as $tingkat) {
            if ($tingkat['min'] === null || $angka >= $tingkat['min']) {
                return $tingkat['huruf'];
            }
        }

        return config('nilai.kosong', '-');
    }

    /** Format angka maksimal 2 desimal (mis. 86.10). NULL -> '-'. */
    public static function tampil(null|int|float|string $angka): string
    {
        if ($angka === null || $angka === '') {
            return config('nilai.kosong', '-');
        }

        return number_format((float) $angka, 2, '.', '');
    }

    /** Keterangan skala untuk legenda di halaman. */
    public static function legenda(): array
    {
        $hasil = [];
        $batasAtas = null;

        foreach (config('nilai.skala', []) as $tingkat) {
            $min = $tingkat['min'];
            $hasil[$tingkat['huruf']] = match (true) {
                $min === null => '< '.$batasAtas,
                $batasAtas === null => '≥ '.$min,
                default => $min.' – < '.$batasAtas,
            };
            $batasAtas = $min;
        }

        return $hasil;
    }
}
