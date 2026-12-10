
@extends('layout.app')

@section('title', 'Dashboard')

@section('content')

<div class="mx-auto max-w-7xl space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-gray-800">Dashboard SiAkad</h2>
        <p class="mt-1 text-sm text-gray-500">
            Sistem Informasi Akademik - Ringkasan data akademik
        </p>
    </div>

    {{-- Ringkasan Data --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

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

    {{-- Grafik Mahasiswa per Prodi --}}
    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <h3 class="mb-5 text-lg font-semibold text-gray-800">
            Jumlah Mahasiswa per Program Studi
        </h3>

        <div class="relative mx-auto h-80 max-w-3xl">
            <canvas id="mahasiswaChart"></canvas>
        </div>
    </div>

    {{-- Daftar Mata Kuliah --}}
    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">
            Daftar Mata Kuliah dan Dosen Pengampu
        </h3>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[650px] text-sm">
                <thead class="bg-purple-900 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Kode MK</th>
                        <th class="px-4 py-3 text-left">Nama Mata Kuliah</th>
                        <th class="px-4 py-3 text-left">SKS</th>
                        <th class="px-4 py-3 text-left">Dosen Pengampu</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($matakuliah as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">{{ $item->kode_mk }}</td>
                            <td class="px-4 py-3">{{ $item->nama_mk }}</td>
                            <td class="px-4 py-3">{{ $item->sks }}</td>
                            <td class="px-4 py-3">
                                {{ $item->dosen?->nama_dosen ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-5 text-center text-gray-500">
                                Belum ada data mata kuliah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Beban Mengajar Dosen --}}
    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">
            Dosen dengan Beban Mengajar Minimal 2 Mata Kuliah
        </h3>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[650px] text-sm">
                <thead class="bg-purple-900 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">NIDN</th>
                        <th class="px-4 py-3 text-left">Nama Dosen</th>
                        <th class="px-4 py-3 text-left">Jumlah Mata Kuliah</th>
                        <th class="px-4 py-3 text-left">Daftar Mata Kuliah</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($bebanMengajar as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">{{ $item->nidn }}</td>
                            <td class="px-4 py-3">{{ $item->nama_dosen }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-medium text-purple-800">
                                    {{ $item->matakuliah_count }} Mata Kuliah
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @foreach ($item->matakuliah as $mk)
                                    {{ $mk->nama_mk }}@if (!$loop->last), @endif
                                @endforeach
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-5 text-center text-gray-500">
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const labels = @json($mahasiswaPerProdi->pluck('prodi'));
    const values = @json($mahasiswaPerProdi->pluck('total'));

    const ctx = document.getElementById('mahasiswaChart');

    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: values,
                    backgroundColor: '#6b21a8',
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
    }
</script>
@endpush
