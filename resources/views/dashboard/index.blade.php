{{-- Menggunakan layout utama SiAkad --}}
@extends('layout.app')

{{-- Mengatur judul halaman --}}
@section('title', 'Dashboard')

{{-- Memasukkan Chart.js dan CSS khusus Dashboard --}}
@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* Membatasi CSS agar hanya memengaruhi Dashboard */
        .dashboard-page {
            color: #26364a;
        }

        /* Judul dan deskripsi halaman */
        .dashboard-page .page-title {
            font-size: 1.7rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .dashboard-page .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        /* Mengatur tiga kartu ringkasan */
        .dashboard-page .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .dashboard-page .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 5px rgba(0,0,0,.04);
        }

        .dashboard-page .card h3 {
            margin: 0 0 12px;
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
        }

        .dashboard-page .number {
            font-size: 30px;
            font-weight: 700;
            color: #26364a;
        }

        /* Tampilan setiap bagian Dashboard */
        .dashboard-page .section {
            background: white;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            margin-bottom: 25px;
            box-shadow: 0 2px 5px rgba(0,0,0,.04);
        }

        .dashboard-page .section h2 {
            color: #26364a;
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 18px;
        }

        /* Mengatur ukuran area grafik */
        .dashboard-page .chart-container {
            position: relative;
            max-width: 650px;
            height: 320px;
            margin: auto;
        }

        /* Membuat tabel bisa digeser pada layar kecil */
        .dashboard-page .table-wrapper {
            overflow-x: auto;
        }

        .dashboard-page table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            min-width: 600px;
        }

        .dashboard-page th,
        .dashboard-page td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 13px;
        }

        .dashboard-page th {
            background: #f3f0ff;
            color: #5b21b6;
            font-weight: 700;
        }

        .dashboard-page tr:hover {
            background: #faf9ff;
        }

        /* Pesan ketika data belum tersedia */
        .dashboard-page .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        /* Label jumlah mata kuliah */
        .dashboard-page .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #ede9fe;
            color: #6d28d9;
            font-size: 12px;
            font-weight: 600;
        }

        /* Penyesuaian tampilan untuk perangkat mobile */
        @media (max-width: 768px) {
            .dashboard-page .cards {
                grid-template-columns: 1fr;
            }

            .dashboard-page .section {
                padding: 16px;
            }

            .dashboard-page .chart-container {
                height: 260px;
            }
        }
    </style>
@endpush

{{-- Awal konten Dashboard --}}
@section('content')

<div class="dashboard-page">

    {{-- Judul halaman --}}
    <h1 class="page-title">Dashboard SiAkad</h1>

    <p class="subtitle">
        Sistem Informasi Akademik - Ringkasan data akademik
    </p>

    {{-- Kartu ringkasan jumlah data --}}
    <div class="cards">

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <h3 class="text-sm font-medium text-gray-500">Total Mahasiswa</h3>
            <div class="mt-2 text-3xl font-bold text-gray-800">
                {{ $jumlahMahasiswa }}
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <h3 class="text-sm font-medium text-gray-500">Total Dosen</h3>
            <div class="mt-2 text-3xl font-bold text-gray-800">
                {{ $jumlahDosen }}
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <h3 class="text-sm font-medium text-gray-500">Total Mata Kuliah</h3>
            <div class="mt-2 text-3xl font-bold text-gray-800">
                {{ $jumlahMatakuliah }}
            </div>
        </div>

    </div>

    {{-- Grafik jumlah mahasiswa berdasarkan program studi --}}
    <div class="section">
        <h2>Jumlah Mahasiswa per Program Studi</h2>

        <div class="relative mx-auto h-80 max-w-3xl">
            <canvas id="mahasiswaChart"></canvas>
        </div>
    </div>

    {{-- Tabel mata kuliah beserta dosen pengampu --}}
    <div class="section">
        <h2>Daftar Mata Kuliah dan Dosen Pengampu</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Dosen Pengampu</th>
                    </tr>
                </thead>

                <tbody>
                    {{-- Menampilkan seluruh mata kuliah dari controller --}}
                    @forelse ($matakuliah as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->kode_mk }}</td>
                            <td>{{ $item->nama_mk }}</td>
                            <td>{{ $item->sks }}</td>
                            <td>{{ $item->dosen?->nama_dosen ?? '-' }}</td>
                        </tr>
                    @empty
                        {{-- Ditampilkan jika belum ada mata kuliah --}}
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada data mata kuliah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel dosen dengan minimal dua mata kuliah --}}
    <div class="section">
        <h2>Dosen dengan Beban Mengajar Minimal 2 Mata Kuliah</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIDN</th>
                        <th>Nama Dosen</th>
                        <th>Jumlah Mata Kuliah</th>
                        <th>Daftar Mata Kuliah</th>
                    </tr>
                </thead>

                <tbody>
                    {{-- Mengambil data beban mengajar dari controller --}}
                    @forelse ($bebanMengajar as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nidn }}</td>
                            <td>{{ $item->nama_dosen }}</td>
                            <td>
                                <span class="badge">
                                    {{ $item->matakuliah_count }} Mata Kuliah
                                </span>
                            </td>
                            <td>
                                {{-- Menampilkan nama mata kuliah yang diampu --}}
                                @foreach ($item->matakuliah as $mk)
                                    {{ $mk->nama_mk }}@if (!$loop->last), @endif
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada dosen yang mengampu minimal 2 mata kuliah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

{{-- JavaScript untuk membuat grafik --}}
@push('scripts')
<script>
    // Mengambil label program studi dan jumlah mahasiswanya
    const labels = @json($mahasiswaPerProdi->pluck('prodi'));
    const values = @json($mahasiswaPerProdi->pluck('total'));

    const chartElement = document.getElementById('mahasiswaChart');

    // Membuat grafik jika elemen canvas tersedia
    if (chartElement) {
        new Chart(chartElement, {
            type: 'bar',

            data: {
                labels: labels,

                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: values,
                    backgroundColor: '#7c3aed',
                    borderRadius: 6
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                // Mengatur sumbu vertikal agar dimulai dari nol
                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    }
</script>
@endpush
