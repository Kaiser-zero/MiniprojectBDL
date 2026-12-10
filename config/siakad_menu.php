<?php

/*
|--------------------------------------------------------------------------
| Menu Sidebar SiAkad
|--------------------------------------------------------------------------
| Konfigurasi navigasi utama aplikasi SiAkad.
| Nama route disesuaikan dengan routes/web.php dan routes/akademik.php.
*/

return [

    // Dashboard
    [
        'label' => 'Dashboard',
        'route' => 'dashboard',
        'active' => ['dashboard'],
    ],

    // Master Data
    [
        'label' => 'Master Data',
        'active' => ['mahasiswa.*', 'dosen.*', 'matakuliah.*'],
        'children' => [
            [
                'label' => 'Data Mahasiswa',
                'route' => 'mahasiswa.index',
                'active' => ['mahasiswa.*'],
            ],
            [
                'label' => 'Data Dosen',
                'route' => 'dosen.index',
                'active' => ['dosen.*'],
            ],
            [
                'label' => 'Data Mata Kuliah',
                'route' => 'matakuliah.index',
                'active' => ['matakuliah.*'],
            ],
        ],
    ],

    // KRS dan Nilai
    [
        'label' => 'KRS & Nilai',
        'route' => 'krs.index',
        'active' => ['krs.*'],
    ],

    // Statistik Mata Kuliah
    [
        'label' => 'Statistik MK',
        'route' => 'statistik.index',
        'active' => ['statistik.*'],
    ],

    // Akademik Mahasiswa
    [
        'label' => 'Akademik Mhs',
        'active' => ['akademik.*'],
        'children' => [
            [
                'label' => 'Profil Akademik',
                'route' => 'akademik.profil',
                'active' => ['akademik.profil', 'akademik.profil.show'],
            ],
            [
                'label' => 'Transkrip',
                'route' => 'akademik.transkrip',
                'active' => ['akademik.transkrip', 'akademik.transkrip.show'],
            ],
        ],
    ],

];
