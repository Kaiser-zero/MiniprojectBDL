<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Akademik | SiAkad</title>

    <style>
        /* Mengatur tampilan dasar seluruh halaman */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f6fb;
            color: #263247;
        }

        /* SIDEBAR: Navigasi utama aplikasi */
        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #172554;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        /* Identitas aplikasi SiAkad */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px 30px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #3b82f6;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 21px;
            font-weight: bold;
        }

        .brand h2 { font-size: 20px; }
        .brand p { color: #a5b4fc; font-size: 11px; margin-top: 3px; }

        /* Pengaturan menu sidebar */
        .menu-title {
            font-size: 10px;
            color: #94a3b8;
            letter-spacing: 1.5px;
            margin: 28px 12px 12px;
            font-weight: bold;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 5px;
            transition: .2s;
        }

        .menu a:hover {
            background: rgba(255,255,255,.09);
            color: white;
        }

        .menu a.active {
            background: #2563eb;
            color: white;
            font-weight: 600;
        }

        .menu-icon { width: 20px; text-align: center; font-size: 16px; }

        .sidebar-footer {
            margin-top: auto;
            padding: 15px 10px;
            border-top: 1px solid rgba(255,255,255,.12);
            font-size: 11px;
            color: #94a3b8;
        }

        /* MAIN: Area konten di sebelah kanan sidebar */
        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* TOPBAR: Informasi halaman dan profil pengguna */
        .topbar {
            height: 75px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
            border-bottom: 1px solid #e8ecf3;
        }

        .breadcrumb { font-size: 12px; color: #94a3b8; }
        .breadcrumb strong { color: #334155; }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .user-info strong { display: block; font-size: 12px; }
        .user-info span { font-size: 11px; color: #94a3b8; }

        /* CONTENT: Pengaturan jarak konten utama */
        .content { padding: 32px 35px; }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            color: #172554;
            margin-bottom: 7px;
        }

        .page-heading p { font-size: 13px; color: #94a3b8; }

        .date-label {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            border-radius: 9px;
            color: #64748b;
            font-size: 12px;
        }

        /* FILTER: Memilih semester, mata kuliah, dan angkatan */
        .filter-card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            border: 1px solid #edf0f5;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(15,23,42,.025);
        }

        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 17px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(3, 1fr) auto;
            gap: 15px;
            align-items: end;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 8px;
        }

        .form-group select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            outline: none;
            background: white;
            color: #334155;
            font-size: 12px;
        }

        .form-group select:focus { border-color: #3b82f6; }

        .btn-filter {
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 22px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-filter:hover { background: #1d4ed8; }

        .btn-reset {
            display: inline-block;
            margin-left: 5px;
            padding: 12px;
            color: #64748b;
            text-decoration: none;
            font-size: 12px;
        }

        /* SUMMARY: Kartu ringkasan statistik */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 21px;
            border-radius: 13px;
            border: 1px solid #edf0f5;
            box-shadow: 0 3px 12px rgba(15,23,42,.025);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 19px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 19px;
        }

        .blue { background: #dbeafe; color: #2563eb; }
        .green { background: #dcfce7; color: #16a34a; }
        .orange { background: #ffedd5; color: #ea580c; }
        .purple { background: #f3e8ff; color: #9333ea; }

        .stat-label { font-size: 11px; color: #94a3b8; margin-bottom: 8px; }
        .stat-value { font-size: 25px; font-weight: 700; color: #172554; }
        .stat-description { font-size: 10px; color: #94a3b8; margin-top: 6px; }

        /* TABLE: Tampilan seluruh tabel laporan */
        .table-card {
            background: white;
            border-radius: 13px;
            border: 1px solid #edf0f5;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(15,23,42,.025);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 19px;
        }

        .table-header h3 {
            font-size: 14px;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .table-header p { color: #94a3b8; font-size: 11px; }

        .table-badge {
            background: #eff6ff;
            color: #2563eb;
            font-size: 10px;
            font-weight: 600;
            padding: 7px 11px;
            border-radius: 20px;
        }

        /* Membuat tabel dapat digeser pada layar kecil */
        .table-wrapper { width: 100%; overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; white-space: nowrap; }
        thead { background: #f8fafc; }

        th {
            padding: 13px 14px;
            text-align: left;
            font-size: 10px;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 12px;
            color: #475569;
        }

        tbody tr:hover { background: #f8fafc; }
        tbody tr:last-child td { border-bottom: none; }

        .code { color: #2563eb; font-weight: 600; }
        .grade { font-weight: 700; color: #172554; }

        /* Label status nilai */
        .badge {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-danger { background: #fee2e2; color: #dc2626; }
        .badge-warning { background: #fef3c7; color: #b45309; }
        .badge-neutral { background: #f1f5f9; color: #64748b; }

        .empty-state {
            text-align: center;
            color: #94a3b8;
            padding: 28px;
            font-size: 12px;
        }

        /* Membagi dua tabel di bagian bawah */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            font-size: 10px;
        }

        /* RESPONSIVE: Penyesuaian untuk tablet dan HP */
        @media (max-width: 1100px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .filter-form { grid-template-columns: repeat(2, 1fr); }
            .bottom-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 700px) {
            .sidebar { width: 65px; padding: 20px 8px; }
            .brand { justify-content: center; padding: 5px 0 25px; }
            .brand-text, .menu-title, .menu-label, .sidebar-footer { display: none; }
            .menu a { justify-content: center; padding: 14px 5px; }
            .menu-icon { font-size: 19px; }
            .main { margin-left: 65px; }
            .content { padding: 22px 15px; }
            .topbar { padding: 0 15px; }
            .stats-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
            .filter-form { grid-template-columns: 1fr; }
            .page-heading { align-items: flex-start; flex-direction: column; gap: 12px; }
            .stat-card { padding: 15px; }
            .stat-value { font-size: 21px; }
            .table-card { padding: 15px; }
        }

        @media (max-width: 400px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

{{-- Menghitung ringkasan data untuk kartu statistik --}}
@php
    $totalMataKuliah = count($mataKuliah);

    // Menjumlahkan seluruh peserta dari hasil laporan.
    $totalPeserta = collect($peserta)->sum('jumlah_peserta');

    // Menghitung rata-rata dari rata-rata setiap mata kuliah.
    $nilaiRataRata = collect($rataRata)
        ->filter(fn($item) => $item->rata_rata !== null)
        ->avg('rata_rata');

    // Menghitung jumlah mahasiswa yang memperoleh nilai di bawah 55.
    $totalTidakLulus = collect($tidakLulus)->sum('jumlah_tidak_lulus');
@endphp

<!-- SIDEBAR: Navigasi utama aplikasi SiAkad -->
<aside class="sidebar">

    <!-- Logo dan identitas aplikasi -->
    <div class="brand">
        <div class="brand-icon">S</div>
        <div class="brand-text">
            <h2>SiAkad</h2>
            <p>Sistem Informasi Akademik</p>
        </div>
    </div>

    <!-- Menu navigasi utama -->
    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="/">
            <span class="menu-icon">▦</span>
            <span class="menu-label">Dashboard</span>
        </a>

        <a href="#">
            <span class="menu-icon">♙</span>
            <span class="menu-label">Data Mahasiswa</span>
        </a>

        <a href="#">
            <span class="menu-icon">♟</span>
            <span class="menu-label">Data Dosen</span>
        </a>

        <a href="#">
            <span class="menu-icon">▤</span>
            <span class="menu-label">Mata Kuliah</span>
        </a>

        <a href="#">
            <span class="menu-icon">▣</span>
            <span class="menu-label">KRS & Nilai</span>
        </a>
    </nav>

    <!-- Menu khusus laporan akademik -->
    <div class="menu-title">AKADEMIK</div>

    <nav class="menu">
        <a href="{{ route('statistik.index') }}" class="active">
            <span class="menu-icon">▥</span>
            <span class="menu-label">Statistik Akademik</span>
        </a>
    </nav>

    <!-- Informasi versi aplikasi -->
    <div class="sidebar-footer">
        SiAkad v1.0<br>
        Sistem Informasi Akademik
    </div>

</aside>


<!-- MAIN: Area konten utama -->
<main class="main">

    <!-- TOPBAR: Breadcrumb dan profil pengguna -->
    <header class="topbar">
        <div class="breadcrumb">
            Akademik &nbsp; / &nbsp; <strong>Statistik Akademik</strong>
        </div>

        <div class="user-profile">
            <div class="avatar">A</div>
            <div class="user-info">
                <strong>Administrator</strong>
                <span>Pengelola Sistem</span>
            </div>
        </div>
    </header>


    <div class="content">

        <!-- JUDUL HALAMAN -->
        <section class="page-heading">
            <div>
                <h1>Statistik Akademik</h1>
                <p>Pantau dan analisis performa akademik mahasiswa.</p>
            </div>

            <div class="date-label">
                ▦ &nbsp; Laporan Akademik
            </div>
        </section>


        <!-- FILTER: Form untuk memilih data laporan -->
        <section class="filter-card">
            <h3 class="section-title">Filter Data Statistik</h3>

            <form action="{{ route('statistik.index') }}" method="GET" class="filter-form">

                <!-- Filter semester -->
                <div class="form-group">
                    <label>Semester Akademik</label>
                    <select name="semester">
                        @forelse($semesterList as $item)
                            <option value="{{ $item->semester }}"
                                {{ $semester == $item->semester ? 'selected' : '' }}>
                                {{ $item->semester }}
                            </option>
                        @empty
                            <option value="">Belum ada semester</option>
                        @endforelse
                    </select>
                </div>

                <!-- Filter mata kuliah -->
                <div class="form-group">
                    <label>Mata Kuliah</label>
                    <select name="kode_mk">
                        <option value="">Semua Mata Kuliah</option>
                        @foreach($mataKuliah as $mk)
                            <option value="{{ $mk->kode_mk }}"
                                {{ $kodeMk == $mk->kode_mk ? 'selected' : '' }}>
                                {{ $mk->kode_mk }} - {{ $mk->nama_mk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter angkatan -->
                <div class="form-group">
                    <label>Angkatan Mahasiswa</label>
                    <select name="angkatan">
                        <option value="">Semua Angkatan</option>
                        @foreach($angkatanList as $item)
                            <option value="{{ $item->angkatan }}"
                                {{ (string)$angkatan === (string)$item->angkatan ? 'selected' : '' }}>
                                {{ $item->angkatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tombol menerapkan dan menghapus filter -->
                <div>
                    <button type="submit" class="btn-filter">Terapkan Filter</button>
                    <a href="{{ route('statistik.index') }}" class="btn-reset">Reset</a>
                </div>

            </form>
        </section>


        <!-- SUMMARY: Ringkasan statistik dalam empat kartu -->
        <section class="stats-grid">

            <!-- Total mata kuliah -->
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon blue">▤</div>
                </div>
                <div class="stat-label">Total Mata Kuliah</div>
                <div class="stat-value">{{ $totalMataKuliah }}</div>
                <div class="stat-description">Mata kuliah terdaftar</div>
            </div>

            <!-- Total pengambilan mata kuliah -->
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon green">♙</div>
                </div>
                <div class="stat-label">Total Pengambilan Mata Kuliah</div>
                <div class="stat-value">{{ number_format($totalPeserta) }}</div>
                <div class="stat-description">Total pengambilan mata kuliah sesuai filter</div>
            </div>

            <!-- Rata-rata nilai -->
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon orange">▥</div>
                </div>
                <div class="stat-label">Rata-rata Nilai</div>
                <div class="stat-value">
                    {{ $nilaiRataRata !== null ? number_format($nilaiRataRata, 2) : '-' }}
                </div>
                <div class="stat-description">Rata-rata nilai per mata kuliah</div>
            </div>

            <!-- Jumlah mahasiswa tidak lulus -->
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon purple">✓</div>
                </div>
                <div class="stat-label">Mahasiswa Tidak Lulus</div>
                <div class="stat-value">{{ number_format($totalTidakLulus) }}</div>
                <div class="stat-description">Nilai di bawah 55</div>
            </div>

        </section>


        <!-- LAPORAN 2c: Rata-rata nilai setiap mata kuliah -->
        <section class="table-card">
            <div class="table-header">
                <div>
                    <h3>Rata-rata Nilai Mata Kuliah</h3>
                    <p>Rekapitulasi nilai rata-rata mahasiswa per mata kuliah.</p>
                </div>
                <span class="table-badge">Laporan 2c</span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Mata Kuliah</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Rata-rata Nilai</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rataRata as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="code">{{ $item->kode_mk }}</td>
                                <td>{{ $item->nama_mk }}</td>
                                <td>
                                    @if($item->rata_rata !== null)
                                        <span class="grade">{{ number_format($item->rata_rata, 2) }}</span>
                                    @else
                                        <span class="badge badge-neutral">Menunggu Nilai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-state">Tidak ada data rata-rata nilai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>


        <!-- LAPORAN 2f: Jumlah peserta berdasarkan angkatan -->
        <section class="table-card">
            <div class="table-header">
                <div>
                    <h3>Jumlah Peserta Berdasarkan Angkatan</h3>
                    <p>Jumlah mahasiswa yang mengambil mata kuliah berdasarkan tahun angkatan.</p>
                </div>
                <span class="table-badge">Laporan 2f</span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Mata Kuliah</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Angkatan</th>
                            <th>Jumlah Peserta</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($peserta as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="code">{{ $item->kode_mk }}</td>
                                <td>{{ $item->nama_mk }}</td>
                                <td>{{ $item->angkatan }}</td>
                                <td>
                                    <span class="badge badge-success">
                                        {{ $item->jumlah_peserta }} Mahasiswa
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">Tidak ada data peserta pada filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>


        <!-- LAPORAN 2g: Nilai tertinggi, terendah, dan jumlah peserta -->
        <section class="table-card">
            <div class="table-header">
                <div>
                    <h3>Statistik Nilai Mata Kuliah</h3>
                    <p>Nilai tertinggi, nilai terendah, dan jumlah peserta.</p>
                </div>
                <span class="table-badge">Laporan 2g</span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Mata Kuliah</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Jumlah Peserta</th>
                            <th>Nilai Tertinggi</th>
                            <th>Nilai Terendah</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($statistikNilai as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="code">{{ $item->kode_mk }}</td>
                                <td>{{ $item->nama_mk }}</td>
                                <td>{{ $item->jumlah_peserta }}</td>

                                <td>
                                    @if($item->nilai_tertinggi !== null)
                                        <span class="badge badge-success">{{ $item->nilai_tertinggi }}</span>
                                    @else
                                        <span class="badge badge-neutral">Belum ada nilai</span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->nilai_terendah !== null)
                                        <span class="badge badge-warning">{{ $item->nilai_terendah }}</span>
                                    @else
                                        <span class="badge badge-neutral">Belum ada nilai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">Belum ada data statistik nilai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>


        <!-- BAGIAN BAWAH: Dua laporan tambahan -->
        <div class="bottom-grid">

            <!-- LAPORAN 2h: Mata kuliah yang tidak memiliki peserta -->
            <section class="table-card">
                <div class="table-header">
                    <div>
                        <h3>Mata Kuliah Tanpa Peserta</h3>
                        <p>Mata kuliah yang belum diambil mahasiswa.</p>
                    </div>
                    <span class="table-badge">2h</span>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Mata Kuliah</th>
                                <th>SKS</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($tanpaPeserta as $item)
                                <tr>
                                    <td class="code">{{ $item->kode_mk }}</td>
                                    <td>{{ $item->nama_mk }}</td>
                                    <td>{{ $item->sks }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-state">Semua mata kuliah memiliki peserta.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>


            <!-- LAPORAN 2j: Jumlah mahasiswa yang tidak lulus -->
            <section class="table-card">
                <div class="table-header">
                    <div>
                        <h3>Mahasiswa Tidak Lulus</h3>
                        <p>Jumlah mahasiswa dengan nilai di bawah 55.</p>
                    </div>
                    <span class="table-badge">2j</span>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Mata Kuliah</th>
                                <th>Jumlah Tidak Lulus</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($tidakLulus as $item)
                                <tr>
                                    <td class="code">{{ $item->kode_mk }}</td>
                                    <td>{{ $item->nama_mk }}</td>
                                    <td>
                                        <span class="badge badge-danger">
                                            {{ $item->jumlah_tidak_lulus }} Mahasiswa
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        Tidak ada mahasiswa dengan nilai di bawah 55.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </div>


        <!-- FOOTER: Informasi hak cipta aplikasi -->
        <footer class="footer">
            © {{ date('Y') }} SiAkad - Sistem Informasi Akademik. All Rights Reserved.
        </footer>

    </div>
</main>

</body>
</html>