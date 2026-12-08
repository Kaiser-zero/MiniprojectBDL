<?php

/*
|--------------------------------------------------------------------------
| Konversi Nilai Angka -> Nilai Huruf (SiAkad)
|--------------------------------------------------------------------------
| SATU-SATUNYA tempat aturan konversi. Ubah di sini jika ketentuan berubah.
|
| Aturan: nilai masuk ke huruf PERTAMA (dari atas) yang batas 'min'-nya
| terpenuhi, sehingga tidak ada nilai yang masuk dua kategori.
|
|   A : nilai >= 80
|   B : 70 <= nilai < 80
|   C : 55 <= nilai < 70
|   D : 40 <= nilai < 55
|   E : nilai < 40
|
| Nilai NULL (belum diinput) tidak dikonversi dan ditampilkan sebagai '-'.
| Data di database TIDAK diubah; konversi hanya untuk tampilan.
*/

return [
    // Urutkan dari batas tertinggi ke terendah.
    'skala' => [
        ['huruf' => 'A', 'min' => 80],
        ['huruf' => 'B', 'min' => 70],
        ['huruf' => 'C', 'min' => 55],
        ['huruf' => 'D', 'min' => 40],
        ['huruf' => 'E', 'min' => null], // sisanya (< 40)
    ],

    // Nilai minimal dinyatakan lulus (Soal 2j: tidak lulus < 55).
    'batas_lulus' => 55,

    // Tampilan untuk nilai yang belum diinput.
    'kosong' => '-',
];
