<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Batas SKS per semester
    |--------------------------------------------------------------------------
    | Dipakai oleh modul KRS. Ubah lewat .env (MAX_SKS_PER_SEMESTER)
    | tanpa perlu mengubah kode.
    */
    'max_sks' => (int) env('MAX_SKS_PER_SEMESTER', 24),

    /*
    |--------------------------------------------------------------------------
    | Semester aktif
    |--------------------------------------------------------------------------
    | Semester yang terpilih secara default di halaman KRS.
    | Format harus sama dengan kolom krs.semester, contoh: "2025/2026 Ganjil".
    */
    'semester_aktif' => env('SEMESTER_AKTIF', '2025/2026 Ganjil'),

];
