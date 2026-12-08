<?php

/*
|--------------------------------------------------------------------------
| Menu Sidebar SiAkad
|--------------------------------------------------------------------------
| Dipakai oleh resources/views/partials/sidebar.blade.php.
|
| - 'route'  : NAMA route. Jika route belum terdaftar, menu tampil dengan
|              tautan '#' sehingga tidak menyebabkan error.
| - 'active' : pola nama route (mendukung wildcard) untuk menandai menu aktif.
|
| Anggota lain cukup mendaftarkan route dengan nama di bawah ini
| (atau mengubah nama route di file ini) agar menu langsung aktif.
*/

return [
    [
        'label' => 'Dashboard',
        'route' => 'dashboard',
        'active' => ['dashboard'],
    ],
    [
        'label' => 'Master Data',
        'route' => 'master.index',
        'active' => ['master.*'],
    ],
    [
        'label' => 'KRS & Nilai',
        'route' => 'krs.index',
        'active' => ['krs.*'],
    ],
    [
        'label' => 'Statistik MK',
        'route' => 'statistik.index',
        'active' => ['statistik.*'],
    ],
    [
        'label' => 'Akademik Mhs',
        'active' => ['akademik.*'],
        'children' => [
            [
                'label' => 'Profil Akademik',
                'route' => 'akademik.profil',
                'active' => ['akademik.profil', 'akademik.profil.*'],
            ],
            [
                'label' => 'Transkrip',
                'route' => 'akademik.transkrip',
                'active' => ['akademik.transkrip', 'akademik.transkrip.*'],
            ],
        ],
    ],
];
