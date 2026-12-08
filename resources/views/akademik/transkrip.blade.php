@extends('layout.app')

@section('title', 'Transkrip Akademik')

@push('head')
<style>
    @media print {
        @page { size: A4 portrait; margin: 15mm; }
        html, body { background: #fff !important; }
        .transkrip { max-width: none !important; border: 0 !important; box-shadow: none !important; padding: 0 !important; }
        .transkrip table { font-size: 10pt; }
        .transkrip tr { break-inside: avoid; page-break-inside: avoid; }
        .transkrip thead { display: table-header-group; }
        .transkrip * { color: #000 !important; }
    }
</style>
@endpush

@section('content')
@use('App\Support\Nilai')

<div class="mx-auto max-w-5xl space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2 print:hidden">
        <a href="{{ route('akademik.profil.show', $mhs->nim) }}" class="text-sm text-purple-700 hover:underline">&larr; Kembali ke profil</a>
        <button type="button" onclick="window.print()"
                class="rounded-lg bg-purple-700 px-4 py-2 text-sm font-medium text-white hover:bg-purple-800 print:hidden">
            Cetak Transkrip
        </button>
    </div>

    <article class="transkrip rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <header class="border-b border-gray-300 pb-4 text-center">
            <h2 class="text-lg font-bold uppercase tracking-wide">Transkrip Akademik</h2>
            <p class="text-sm text-gray-600">SiAkad – Sistem Informasi Akademik</p>
        </header>

        {{-- Identitas --}}
        <dl class="mt-4 grid grid-cols-1 gap-x-8 gap-y-1 text-sm sm:grid-cols-2">
            <div class="flex gap-2"><dt class="w-28 text-gray-500">NIM</dt><dd class="font-mono">: {{ $mhs->nim }}</dd></div>
            <div class="flex gap-2"><dt class="w-28 text-gray-500">Program Studi</dt><dd>: {{ $mhs->nama_prodi }}</dd></div>
            <div class="flex gap-2"><dt class="w-28 text-gray-500">Nama</dt><dd>: {{ $mhs->nama }}</dd></div>
            <div class="flex gap-2"><dt class="w-28 text-gray-500">Fakultas</dt><dd>: {{ $mhs->fakultas ?? '-' }}</dd></div>
            <div class="flex gap-2"><dt class="w-28 text-gray-500">Angkatan</dt><dd>: {{ $mhs->angkatan }}</dd></div>
        </dl>

        {{-- Tabel transkrip --}}
        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full border-collapse text-sm">
                <thead>
                    <tr class="border-y border-gray-400 bg-gray-50 text-left text-xs uppercase tracking-wide">
                        <th class="px-2 py-2">No</th>
                        <th class="px-2 py-2">Tahun Ajaran</th>
                        <th class="px-2 py-2">Semester</th>
                        <th class="px-2 py-2">Kode MK</th>
                        <th class="px-2 py-2">Nama Mata Kuliah</th>
                        <th class="px-2 py-2 text-center">SKS</th>
                        <th class="px-2 py-2 text-center">Nilai Angka</th>
                        <th class="px-2 py-2 text-center">Nilai Huruf</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($grup as $g)
                        @foreach ($g['baris'] as $b)
                            <tr class="border-b border-gray-100">
                                <td class="px-2 py-2">{{ $b->nomor }}</td>
                                <td class="px-2 py-2">{{ $b->tahun_ajaran }}</td>
                                <td class="px-2 py-2">{{ $b->semester }}</td>
                                <td class="px-2 py-2 font-mono">{{ $b->kode_mk }}</td>
                                <td class="px-2 py-2">{{ $b->nama_mk }}</td>
                                <td class="px-2 py-2 text-center">{{ $b->sks }}</td>
                                <td class="px-2 py-2 text-center">{{ $b->nilai_tampil }}</td>
                                <td class="px-2 py-2 text-center font-semibold">{{ $b->huruf }}</td>
                            </tr>
                        @endforeach
                        <tr class="border-b border-gray-400 bg-purple-50 text-xs font-semibold">
                            <td colspan="5" class="px-2 py-2 text-right">
                                Total semester {{ $g['tahun_ajaran'] }} {{ $g['semester'] }}
                                ({{ $g['total_mk'] }} MK)
                            </td>
                            <td class="px-2 py-2 text-center">{{ $g['total_sks'] }}</td>
                            <td colspan="2" class="px-2 py-2">
                                Rata-rata tertimbang: {{ Nilai::tampil($g['rata']->rata_rata_tertimbang ?? null) }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-2 py-8 text-center text-gray-500">Mahasiswa ini belum memiliki riwayat KRS.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Ringkasan keseluruhan --}}
        <section class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
            <div class="space-y-1">
                <div class="flex justify-between border-b border-gray-200 py-1"><span>Total mata kuliah</span><strong>{{ $totalMk }}</strong></div>
                <div class="flex justify-between border-b border-gray-200 py-1"><span>Total SKS keseluruhan</span><strong>{{ $totalSks }}</strong></div>
                <div class="flex justify-between border-b border-gray-200 py-1"><span>SKS yang sudah bernilai</span><strong>{{ (int) ($rataKeseluruhan->sks_dinilai ?? 0) }}</strong></div>
                <div class="flex justify-between py-1"><span>Rata-rata nilai tertimbang SKS</span><strong>{{ Nilai::tampil($rataKeseluruhan->rata_rata_tertimbang ?? null) }}</strong></div>
                <p class="pt-1 text-xs text-gray-500">Rata-rata tertimbang = Σ(nilai angka × SKS) ÷ Σ SKS, hanya dari mata kuliah yang sudah bernilai.</p>
            </div>
            <div class="text-xs text-gray-600">
                <div class="mb-1 font-semibold">Keterangan nilai huruf</div>
                <ul class="grid grid-cols-2 gap-x-4">
                    @foreach (Nilai::legenda() as $huruf => $rentang)
                        <li><strong>{{ $huruf }}</strong> : {{ $rentang }}</li>
                    @endforeach
                </ul>
                <p class="mt-1">Tanda “-” berarti nilai belum diinput.</p>
            </div>
        </section>

        <footer class="mt-6 text-right text-xs text-gray-500">
            Dicetak: {{ now()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
        </footer>
    </article>
</div>
@endsection
