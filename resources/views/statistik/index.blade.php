@extends('layout.app')

@section('title', 'Statistik Akademik')

@push('head')
<style>
    /* Pengaturan dasar halaman statistik */
    .statistik-page {
        color: #334155;
    }

    /* Judul halaman */
    .statistik-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .statistik-heading h1 {
        font-size: 25px;
        font-weight: 700;
        color: #312e81;
        margin-bottom: 7px;
    }

    .statistik-heading p {
        font-size: 13px;
        color: #94a3b8;
    }

    .statistik-date {
        background: white;
        border: 1px solid #e2e8f0;
        padding: 10px 15px;
        border-radius: 9px;
        color: #64748b;
        font-size: 12px;
        white-space: nowrap;
    }

    /* FILTER DATA */
    .statistik-filter {
        background: white;
        padding: 22px;
        border-radius: 13px;
        border: 1px solid #edf0f5;
        margin-bottom: 25px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    }

    .statistik-section-title {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 17px;
    }

    .statistik-filter-form {
        display: grid;
        grid-template-columns: repeat(3, 1fr) auto;
        gap: 15px;
        align-items: end;
    }

    .statistik-form-group label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 8px;
    }

    .statistik-form-group select {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        outline: none;
        background: white;
        color: #334155;
        font-size: 12px;
    }

    .statistik-form-group select:focus {
        border-color: #8b5cf6;
    }

    .statistik-btn-filter {
        background: #7c3aed;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 22px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }

    .statistik-btn-filter:hover {
        background: #6d28d9;
    }

    .statistik-btn-reset {
        display: inline-block;
        margin-left: 5px;
        padding: 12px;
        color: #64748b;
        text-decoration: none;
        font-size: 12px;
    }

    /* KARTU RINGKASAN STATISTIK */
    .statistik-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .statistik-stat-card {
        background: white;
        padding: 21px;
        border-radius: 13px;
        border: 1px solid #edf0f5;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    }

    .statistik-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 19px;
    }

    .statistik-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 19px;
    }

    .statistik-blue {
        background: #ede9fe;
        color: #7c3aed;
    }

    .statistik-green {
        background: #dcfce7;
        color: #16a34a;
    }

    .statistik-orange {
        background: #ffedd5;
        color: #ea580c;
    }

    .statistik-purple {
        background: #f3e8ff;
        color: #9333ea;
    }

    .statistik-stat-label {
        font-size: 11px;
        color: #94a3b8;
        margin-bottom: 8px;
    }

    .statistik-stat-value {
        font-size: 25px;
        font-weight: 700;
        color: #312e81;
    }

    .statistik-stat-description {
        font-size: 10px;
        color: #94a3b8;
        margin-top: 6px;
    }

    /* AREA GRAFIK CHART.JS */
    .statistik-chart-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    .statistik-chart-card {
        background: white;
        border-radius: 13px;
        border: 1px solid #edf0f5;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
        min-width: 0;
    }

    .statistik-chart-header {
        margin-bottom: 20px;
    }

    .statistik-chart-header h3 {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .statistik-chart-header p {
        font-size: 11px;
        color: #94a3b8;
    }

    /* Menentukan tinggi area grafik */
    .statistik-chart-container {
        position: relative;
        width: 100%;
        height: 300px;
    }

    /* TABEL STATISTIK */
    .statistik-table-card {
        background: white;
        border-radius: 13px;
        border: 1px solid #edf0f5;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    }

    .statistik-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 19px;
    }

    .statistik-table-header h3 {
        font-size: 14px;
        color: #1e293b;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .statistik-table-header p {
        color: #94a3b8;
        font-size: 11px;
    }

    .statistik-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .statistik-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .statistik-table thead {
        background: #f8fafc;
    }

    .statistik-table th {
        padding: 13px 14px;
        text-align: left;
        font-size: 10px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .statistik-table td {
        padding: 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12px;
        color: #475569;
    }

    .statistik-table tbody tr:hover {
        background: #faf9ff;
    }

    .statistik-table tbody tr:last-child td {
        border-bottom: none;
    }

    .statistik-code {
        color: #7c3aed !important;
        font-weight: 600;
    }

    .statistik-grade {
        font-weight: 700;
        color: #312e81 !important;
    }

    /* LABEL STATUS NILAI */
    .statistik-badge {
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        display: inline-block;
    }

    .statistik-badge-success {
        background: #dcfce7;
        color: #15803d;
    }

    .statistik-badge-danger {
        background: #fee2e2;
        color: #dc2626;
    }

    .statistik-badge-warning {
        background: #fef3c7;
        color: #b45309;
    }

    .statistik-badge-neutral {
        background: #f1f5f9;
        color: #64748b;
    }

    .statistik-empty {
        text-align: center;
        color: #94a3b8 !important;
        padding: 28px !important;
        font-size: 12px !important;
    }

    /* DUA TABEL DI BAGIAN BAWAH */
    .statistik-bottom-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .statistik-footer {
        text-align: center;
        padding: 20px;
        color: #94a3b8;
        font-size: 10px;
    }

    /* RESPONSIVE UNTUK TABLET */
    @media (max-width: 1100px) {
        .statistik-stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .statistik-filter-form {
            grid-template-columns: repeat(2, 1fr);
        }

        .statistik-bottom-grid,
        .statistik-chart-grid {
            grid-template-columns: 1fr;
        }
    }

    /* RESPONSIVE UNTUK HP */
    @media (max-width: 700px) {
        .statistik-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .statistik-stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .statistik-filter-form {
            grid-template-columns: 1fr;
        }

        .statistik-stat-card {
            padding: 15px;
        }

        .statistik-stat-value {
            font-size: 21px;
        }

        .statistik-table-card,
        .statistik-chart-card {
            padding: 15px;
        }

        .statistik-chart-container {
            height: 260px;
        }
    }

    @media (max-width: 400px) {
        .statistik-stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush


@section('content')

{{-- Menghitung data ringkasan dan menyiapkan data grafik --}}
@php

    // Menghitung jumlah seluruh mata kuliah.
    $totalMataKuliah = count($mataKuliah);

    // Menghitung jumlah seluruh baris peserta.
    // Satu baris mewakili satu mahasiswa pada satu mata kuliah.
    $totalPeserta = count($peserta);

    // Menghitung rata-rata dari rata-rata setiap mata kuliah.
    $nilaiRataRata = collect($rataRata)
        ->filter(fn($item) => $item->rata_rata !== null)
        ->avg('rata_rata');

    // Menghitung jumlah pengambilan dengan nilai di bawah 55.
    $totalTidakLulus = collect($tidakLulus)
        ->sum('jumlah_tidak_lulus');


    // Menyiapkan label nama mata kuliah untuk grafik.
    $chartNilai = collect($rataRata)
        ->filter(fn($item) => $item->rata_rata !== null)
        ->values();

    $chartNilaiLabels = $chartNilai
        ->map(fn($item) => $item->nama_mk)
        ->values();

    // Menyiapkan data rata-rata nilai untuk grafik.
    $chartNilaiData = $chartNilai
        ->map(fn($item) => (float) $item->rata_rata)
        ->values();


    // Mengelompokkan daftar peserta berdasarkan angkatan.
    // Setiap baris peserta dihitung sebagai satu pengambilan.
    $chartAngkatan = collect($peserta)
        ->groupBy('angkatan')
        ->map(fn($items) => $items->count())
        ->sortKeys();

    // Menyiapkan label dan nilai grafik angkatan.
    $chartAngkatanLabels = $chartAngkatan->keys()->values();
    $chartAngkatanData = $chartAngkatan->values();

@endphp


<div class="statistik-page">

    {{-- JUDUL HALAMAN --}}
    <section class="statistik-heading">
        <div>
            <h1>Statistik Akademik</h1>
            <p>Pantau dan analisis performa akademik mahasiswa.</p>
        </div>
    </section>


    {{-- FILTER DATA STATISTIK --}}
    <section class="statistik-filter">

        <h3 class="statistik-section-title">
            Filter Data Statistik
        </h3>

        <form action="{{ route('statistik.index') }}"
              method="GET"
              class="statistik-filter-form">

            {{-- Filter berdasarkan semester --}}
            <div class="statistik-form-group">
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

            {{-- Filter berdasarkan mata kuliah --}}
            <div class="statistik-form-group">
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

            {{-- Filter berdasarkan angkatan --}}
            <div class="statistik-form-group">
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

            {{-- Tombol untuk menerapkan atau menghapus filter --}}
            <div>
                <button type="submit" class="statistik-btn-filter">
                    Terapkan Filter
                </button>

                <a href="{{ route('statistik.index') }}"
                   class="statistik-btn-reset">
                    Reset
                </a>
            </div>

        </form>
    </section>


    {{-- KARTU RINGKASAN STATISTIK --}}
    <section class="statistik-stats-grid">

        {{-- Kartu total mata kuliah --}}
        <div class="statistik-stat-card">
            <div class="statistik-stat-top">
                <div class="statistik-stat-icon statistik-blue">▤</div>
            </div>

            <div class="statistik-stat-label">
                Total Mata Kuliah
            </div>

            <div class="statistik-stat-value">
                {{ $totalMataKuliah }}
            </div>

            <div class="statistik-stat-description">
                Mata kuliah terdaftar
            </div>
        </div>

        {{-- Kartu total pengambilan mata kuliah --}}
        <div class="statistik-stat-card">
            <div class="statistik-stat-top">
                <div class="statistik-stat-icon statistik-green">♙</div>
            </div>

            <div class="statistik-stat-label">
                Total Pengambilan Mata Kuliah
            </div>

            <div class="statistik-stat-value">
                {{ number_format($totalPeserta) }}
            </div>

            <div class="statistik-stat-description">
                Total pengambilan mata kuliah sesuai filter
            </div>
        </div>

        {{-- Kartu rata-rata nilai --}}
        <div class="statistik-stat-card">
            <div class="statistik-stat-top">
                <div class="statistik-stat-icon statistik-orange">▥</div>
            </div>

            <div class="statistik-stat-label">
                Rata-rata Nilai
            </div>

            <div class="statistik-stat-value">
                {{ $nilaiRataRata !== null ? number_format($nilaiRataRata, 2) : '-' }}
            </div>

            <div class="statistik-stat-description">
                Rata-rata nilai per mata kuliah
            </div>
        </div>

        {{-- Kartu mahasiswa tidak lulus --}}
        <div class="statistik-stat-card">
            <div class="statistik-stat-top">
                <div class="statistik-stat-icon statistik-purple">✓</div>
            </div>

            <div class="statistik-stat-label">
                Mahasiswa Tidak Lulus
            </div>

            <div class="statistik-stat-value">
                {{ number_format($totalTidakLulus) }}
            </div>

            <div class="statistik-stat-description">
                Nilai di bawah 55
            </div>
        </div>

    </section>


    {{-- GRAFIK STATISTIK MENGGUNAKAN CHART.JS --}}
    <section class="statistik-chart-grid">

        {{-- Grafik rata-rata nilai setiap mata kuliah --}}
        <div class="statistik-chart-card">

            <div class="statistik-chart-header">
                <h3>Grafik Rata-rata Nilai Mata Kuliah</h3>
                <p>
                    Perbandingan rata-rata nilai mahasiswa pada setiap mata kuliah.
                </p>
            </div>

            {{-- Canvas sebagai tempat grafik batang ditampilkan --}}
            <div class="statistik-chart-container">
                <canvas id="chartNilai"></canvas>
            </div>

        </div>


        {{-- Grafik pengambilan mata kuliah berdasarkan angkatan --}}
        <div class="statistik-chart-card">

            <div class="statistik-chart-header">
                <h3>Grafik Pengambilan Mata Kuliah per Angkatan</h3>
                <p>
                    Jumlah pengambilan mata kuliah berdasarkan angkatan mahasiswa.
                </p>
            </div>

            {{-- Canvas sebagai tempat grafik lingkaran ditampilkan --}}
            <div class="statistik-chart-container">
                <canvas id="chartAngkatan"></canvas>
            </div>

        </div>

    </section>


    {{-- TABEL RATA-RATA NILAI MATA KULIAH --}}
    <section class="statistik-table-card">

        <div class="statistik-table-header">
            <div>
                <h3>Rata-rata Nilai Mata Kuliah</h3>
                <p>
                    Rekapitulasi nilai rata-rata mahasiswa per mata kuliah.
                </p>
            </div>
        </div>

        <div class="statistik-table-wrapper">
            <table class="statistik-table">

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

                            <td class="statistik-code">
                                {{ $item->kode_mk }}
                            </td>

                            <td>{{ $item->nama_mk }}</td>

                            <td>
                                @if($item->rata_rata !== null)
                                    <span class="statistik-grade">
                                        {{ number_format($item->rata_rata, 2) }}
                                    </span>
                                @else
                                    <span class="statistik-badge statistik-badge-neutral">
                                        Menunggu Nilai
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="statistik-empty">
                                Tidak ada data rata-rata nilai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </section>


    {{-- TABEL 2f: DAFTAR PESERTA MATA KULIAH --}}
    <section class="statistik-table-card">

        <div class="statistik-table-header">
            <div>
                <h3>Daftar Peserta Mata Kuliah</h3>
                <p>
                    Daftar mahasiswa yang mengambil mata kuliah berdasarkan angkatan.
                </p>
            </div>
        </div>

        <div class="statistik-table-wrapper">
            <table class="statistik-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Angkatan</th>
                        <th>Kode Mata Kuliah</th>
                        <th>Nama Mata Kuliah</th>
                        <th>Semester</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($peserta as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="statistik-code">
                                {{ $item->nim }}
                            </td>

                            <td>
                                {{ $item->nama }}
                            </td>

                            <td>
                                {{ $item->angkatan }}
                            </td>

                            <td class="statistik-code">
                                {{ $item->kode_mk }}
                            </td>

                            <td>
                                {{ $item->nama_mk }}
                            </td>

                            <td>
                                {{ $item->semester }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="statistik-empty">
                                Tidak ada peserta mata kuliah pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </section>


    {{-- TABEL STATISTIK NILAI MATA KULIAH --}}
    <section class="statistik-table-card">

        <div class="statistik-table-header">
            <div>
                <h3>Statistik Nilai Mata Kuliah</h3>
                <p>
                    Nilai tertinggi, nilai terendah, dan jumlah peserta.
                </p>
            </div>
        </div>

        <div class="statistik-table-wrapper">
            <table class="statistik-table">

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

                            <td class="statistik-code">
                                {{ $item->kode_mk }}
                            </td>

                            <td>{{ $item->nama_mk }}</td>

                            <td>{{ $item->jumlah_peserta }}</td>

                            <td>
                                @if($item->nilai_tertinggi !== null)
                                    <span class="statistik-badge statistik-badge-success">
                                        {{ $item->nilai_tertinggi }}
                                    </span>
                                @else
                                    <span class="statistik-badge statistik-badge-neutral">
                                        Belum ada nilai
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($item->nilai_terendah !== null)
                                    <span class="statistik-badge statistik-badge-warning">
                                        {{ $item->nilai_terendah }}
                                    </span>
                                @else
                                    <span class="statistik-badge statistik-badge-neutral">
                                        Belum ada nilai
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="statistik-empty">
                                Belum ada data statistik nilai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </section>


    {{-- DUA TABEL TAMBAHAN --}}
    <div class="statistik-bottom-grid">

        {{-- Tabel mata kuliah tanpa peserta --}}
        <section class="statistik-table-card">

            <div class="statistik-table-header">
                <div>
                    <h3>Mata Kuliah Tanpa Peserta</h3>
                    <p>Mata kuliah yang belum diambil mahasiswa.</p>
                </div>
            </div>

            <div class="statistik-table-wrapper">
                <table class="statistik-table">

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
                                <td class="statistik-code">
                                    {{ $item->kode_mk }}
                                </td>

                                <td>{{ $item->nama_mk }}</td>

                                <td>{{ $item->sks }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="statistik-empty">
                                    Semua mata kuliah memiliki peserta.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </section>


        {{-- Tabel mahasiswa tidak lulus --}}
        <section class="statistik-table-card">

            <div class="statistik-table-header">
                <div>
                    <h3>Mahasiswa Tidak Lulus</h3>
                    <p>Jumlah mahasiswa dengan nilai di bawah 55.</p>
                </div>
            </div>

            <div class="statistik-table-wrapper">
                <table class="statistik-table">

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
                                <td class="statistik-code">
                                    {{ $item->kode_mk }}
                                </td>

                                <td>{{ $item->nama_mk }}</td>

                                <td>
                                    <span class="statistik-badge statistik-badge-danger">
                                        {{ $item->jumlah_tidak_lulus }} Mahasiswa
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="statistik-empty">
                                    Tidak ada mahasiswa dengan nilai di bawah 55.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </section>

    </div>


    {{-- FOOTER HALAMAN --}}
    <footer class="statistik-footer">
        © {{ date('Y') }} SiAkad - Sistem Informasi Akademik. All Rights Reserved.
    </footer>

</div>

@endsection


{{-- SCRIPT CHART.JS --}}
@push('scripts')

{{-- Memanggil library Chart.js dari CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Mengambil data grafik dari Controller Laravel.
    const nilaiLabels = @json($chartNilaiLabels);
    const nilaiData = @json($chartNilaiData);

    const angkatanLabels = @json($chartAngkatanLabels);
    const angkatanData = @json($chartAngkatanData);


    // ==========================================
    // 1. GRAFIK RATA-RATA NILAI MATA KULIAH
    // ==========================================

    // Mengambil elemen canvas sebagai tempat grafik ditampilkan.
    const canvasNilai = document.getElementById('chartNilai');

    if (canvasNilai) {

        // Membuat grafik batang untuk membandingkan nilai setiap mata kuliah.
        new Chart(canvasNilai, {
            type: 'bar',

            // Mengatur label mata kuliah dan nilai rata-ratanya.
            data: {
                labels: nilaiLabels,

                datasets: [{
                    label: 'Rata-rata Nilai',
                    data: nilaiData,
                    backgroundColor: 'rgba(124, 58, 237, 0.75)',
                    borderColor: '#7c3aed',
                    borderWidth: 1,
                    borderRadius: 6,
                    maxBarThickness: 45
                }]
            },

            // Mengatur tampilan dan interaksi grafik.
            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    // Menyembunyikan legenda karena hanya ada satu dataset.
                    legend: {
                        display: false
                    },

                    // Menampilkan nilai ketika grafik diarahkan dengan kursor.
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Rata-rata: ' +
                                    Number(context.raw).toFixed(2);
                            }
                        }
                    }
                },

                // Mengatur sumbu X dan Y.
                scales: {
                    y: {
                        beginAtZero: true,
                        suggestedMax: 100,

                        title: {
                            display: true,
                            text: 'Nilai'
                        }
                    },

                    x: {
                        ticks: {
                            maxRotation: 45,
                            minRotation: 0
                        }
                    }
                }
            }
        });
    }


    // ==========================================
    // 2. GRAFIK PENGAMBILAN PER ANGKATAN
    // ==========================================

    // Mengambil elemen canvas untuk grafik angkatan.
    const canvasAngkatan = document.getElementById('chartAngkatan');

    if (canvasAngkatan) {

        // Membuat grafik doughnut untuk menunjukkan perbandingan antarangkatan.
        new Chart(canvasAngkatan, {
            type: 'doughnut',

            // Mengatur label angkatan dan jumlah pengambilan mata kuliah.
            data: {
                labels: angkatanLabels,

                datasets: [{
                    label: 'Jumlah Pengambilan',
                    data: angkatanData,

                    // Memberikan warna berbeda untuk setiap angkatan.
                    backgroundColor: [
                        '#7c3aed',
                        '#a78bfa',
                        '#c4b5fd',
                        '#ddd6fe',
                        '#6d28d9',
                        '#8b5cf6'
                    ],

                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 8
                }]
            },

            // Mengatur tampilan legenda dan tooltip grafik.
            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    // Menampilkan keterangan angkatan di bawah grafik.
                    legend: {
                        position: 'bottom',

                        labels: {
                            padding: 18,
                            usePointStyle: true
                        }
                    },

                    // Menampilkan jumlah pengambilan ketika grafik diarahkan.
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Angkatan ' + context.label +
                                    ': ' + context.raw + ' pengambilan';
                            }
                        }
                    }
                }
            }
        });
    }

});
</script>

@endpush