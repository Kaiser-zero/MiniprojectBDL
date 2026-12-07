<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SiAkad</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #26364a;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
        }

        .card h3 {
            margin: 0 0 12px;
            color: #64748b;
            font-size: 15px;
        }

        .number {
            font-size: 30px;
            font-weight: bold;
            color: #26364a;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .section h2 {
            color: #26364a;
            font-size: 20px;
            margin-top: 0;
        }

        .chart-container {
            max-width: 650px;
            height: 320px;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #26364a;
            color: white;
        }

        tr:nth-child(even) {
            background: #f4f6f9;
        }

        .empty {
            text-align: center;
            color: #64748b;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            background: #dbeafe;
            color: #1e40af;
            font-size: 12px;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .section {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Dashboard SiAkad</h1>
    <p class="subtitle">
        Sistem Informasi Akademik - Ringkasan data akademik
    </p>

    <!-- Ringkasan Data -->
    <div class="cards">

        <div class="card">
            <h3>Total Mahasiswa</h3>
            <div class="number">{{ $jumlahMahasiswa }}</div>
        </div>

        <div class="card">
            <h3>Total Dosen</h3>
            <div class="number">{{ $jumlahDosen }}</div>
        </div>

        <div class="card">
            <h3>Total Mata Kuliah</h3>
            <div class="number">{{ $jumlahMatakuliah }}</div>
        </div>

    </div>

    <!-- Grafik Mahasiswa per Prodi -->
    <div class="section">
        <h2>Jumlah Mahasiswa per Program Studi</h2>

        <div class="chart-container">
            <canvas id="mahasiswaChart"></canvas>
        </div>
    </div>

    <!-- Daftar Mata Kuliah -->
    <div class="section">
        <h2>Daftar Mata Kuliah dan Dosen Pengampu</h2>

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
                @forelse ($matakuliah as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_mk }}</td>
                        <td>{{ $item->nama_mk }}</td>
                        <td>{{ $item->sks }}</td>
                        <td>{{ $item->dosen?->nama_dosen ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada data mata kuliah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Beban Mengajar Dosen -->
    <div class="section">
        <h2>Dosen dengan Beban Mengajar Minimal 2 Mata Kuliah</h2>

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

<script>
    const labels = @json($mahasiswaPerProdi->pluck('prodi'));
    const values = @json($mahasiswaPerProdi->pluck('total'));

    const ctx = document.getElementById('mahasiswaChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Mahasiswa',
                data: values,
                backgroundColor: '#26364a',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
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
</script>

</body>
</html>
