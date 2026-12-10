@extends('layout.app')

@section('title', 'Transkrip Akademik')

@use('App\Support\Nilai')

@push('head')
<style>
    .transkrip-page {
        color: #26364a;
    }

    /* Kartu utama transkrip */
    .transkrip-page .transkrip {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 5px rgba(0,0,0,.04);
    }

    /* Header dokumen */
    .transkrip-page .document-header {
        text-align: center;
        border-bottom: 2px solid #6d28d9;
        padding-bottom: 18px;
    }

    .transkrip-page .document-header h2 {
        color: #26364a;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .transkrip-page .document-header p {
        color: #64748b;
        font-size: 13px;
        margin-top: 5px;
    }

    /* Identitas mahasiswa: dua kolom */
    .transkrip-page .identity-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
        margin-top: 18px;
    }

    .transkrip-page .identity-item {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        padding: 17px 18px;
        border: 1px solid #eee9ff;
        border-radius: 10px;
        background: #faf9ff;
        min-height: 85px;
    }

    .transkrip-page .identity-label {
        display: block;
        width: 100%;
        margin: 0;
        padding: 0;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .transkrip-page .identity-value {
        display: block;
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
        color: #26364a;
        font-size: 14px;
        font-weight: 600;
        text-align: left;
        overflow-wrap: anywhere;
    }

    /* Judul bagian */
    .transkrip-page .section-title {
        color: #26364a;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    /* Jarak antarbagian */
    .transkrip-page section + section {
        margin-top: 32px;
    }

    /* Tabel transkrip */
    .transkrip-page .table-wrapper {
        overflow-x: auto;
    }

    .transkrip-page table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .transkrip-page th {
        padding: 13px 10px;
        background: #f3f0ff;
        color: #5b21b6;
        border-bottom: 1px solid #ddd6fe;
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .3px;
        white-space: nowrap;
    }

    .transkrip-page td {
        padding: 12px 10px;
        border-bottom: 1px solid #e5e7eb;
        color: #475569;
        font-size: 12px;
    }

    .transkrip-page tbody tr:hover {
        background: #faf9ff;
    }

    /* Total setiap semester */
    .transkrip-page .semester-total {
        background: #f5f3ff;
        color: #5b21b6;
        font-size: 11px;
        font-weight: 700;
    }

    .transkrip-page .semester-total td {
        color: #5b21b6;
        border-bottom: 1px solid #ddd6fe;
    }

    /* Badge nilai huruf */
    .transkrip-page .grade-badge {
        display: inline-block;
        min-width: 30px;
        padding: 4px 8px;
        border-radius: 20px;
        background: #ede9fe;
        color: #6d28d9;
        text-align: center;
        font-size: 11px;
        font-weight: 700;
    }

    /* Pesan kosong */
    .transkrip-page .empty {
        padding: 35px;
        text-align: center;
        color: #64748b;
    }

    /* Ringkasan keseluruhan */
    .transkrip-page .summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-top: 18px;
    }

    .transkrip-page .summary-card {
        padding: 18px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #fff;
    }

    .transkrip-page .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 10px 0;
        border-bottom: 1px solid #e5e7eb;
        font-size: 13px;
    }

    .transkrip-page .summary-row:last-child {
        border-bottom: none;
    }

    .transkrip-page .summary-row strong {
        color: #5b21b6;
        text-align: right;
    }

    /* Keterangan nilai */
    .transkrip-page .grade-legend {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-top: 14px;
    }

    .transkrip-page .legend-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 10px;
        border-radius: 7px;
        background: #f9fafb;
        font-size: 12px;
    }

    .transkrip-page .legend-letter {
        display: flex;
        width: 28px;
        height: 28px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        background: #ede9fe;
        color: #6d28d9;
        font-weight: 700;
    }

    /* Footer dokumen */
    .transkrip-page .document-footer {
        margin-top: 25px;
        padding-top: 13px;
        border-top: 1px solid #e5e7eb;
        color: #64748b;
        font-size: 11px;
        text-align: right;
    }

    /* Tampilan tablet dan mobile */
    @media (max-width: 640px) {
        .transkrip-page .transkrip {
            padding: 16px;
        }

        .transkrip-page .identity-grid,
        .transkrip-page .summary-grid {
            grid-template-columns: 1fr;
        }

        .transkrip-page .document-header h2 {
            font-size: 18px;
        }
    }

    /* Pengaturan cetak */
    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        html, body {
            background: white !important;
            color: black !important;
        }

        body {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .print\:hidden,
        #sidebar,
        #sidebar-overlay {
            display: none !important;
        }

        .transkrip-page {
            width: 100% !important;
            max-width: none !important;
        }

        .transkrip-page .transkrip {
            width: 100% !important;
            max-width: none !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        .transkrip-page .table-wrapper {
            overflow: visible !important;
        }

        .transkrip-page table {
            width: 100% !important;
            min-width: 0 !important;
        }

        .transkrip-page th,
        .transkrip-page td {
            padding: 7px 5px !important;
            font-size: 8pt !important;
        }

        .transkrip-page tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .transkrip-page thead {
            display: table-header-group;
        }

        .transkrip-page .identity-item,
        .transkrip-page .summary-card {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .transkrip-page .document-footer {
            color: black !important;
        }

        .transkrip-page * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>
@endpush

@section('content')

<div class="transkrip-page mx-auto max-w-6xl space-y-5">

    {{-- Navigasi dan tombol cetak --}}
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">

        <a href="{{ route('akademik.profil.show', $mhs->nim) }}"
           class="text-sm font-medium text-purple-700 hover:underline">
            &larr; Kembali ke Profil
        </a>

        <button type="button"
                onclick="window.print()"
                class="rounded-lg bg-purple-700 px-4 py-2 text-sm font-medium text-white hover:bg-purple-800">
            Cetak Transkrip
        </button>

    </div>

    {{-- Dokumen transkrip --}}
    <article class="transkrip">

        {{-- Header --}}
        <header class="document-header">
            <h2>TRANSKRIP AKADEMIK</h2>
            <p>SiAkad – Sistem Informasi Akademik</p>
        </header>

        {{-- Identitas mahasiswa --}}
        <section class="mt-5">

            <h3 class="section-title">
                Identitas Mahasiswa
            </h3>

            <div class="identity-grid">

                {{-- NIM --}}
                <div class="identity-item">
                    <span class="identity-label">NIM</span>
                    <span class="identity-value font-mono">
                        {{ $mhs->nim }}
                    </span>
                </div>

                {{-- Nama mahasiswa --}}
                <div class="identity-item">
                    <span class="identity-label">Nama Mahasiswa</span>
                    <span class="identity-value">
                        {{ $mhs->nama }}
                    </span>
                </div>

                {{-- Program studi --}}
                <div class="identity-item">
                    <span class="identity-label">Program Studi</span>
                    <span class="identity-value">
                        {{ $mhs->nama_prodi }}
                    </span>
                </div>

                {{-- Angkatan --}}
                <div class="identity-item">
                    <span class="identity-label">Angkatan</span>
                    <span class="identity-value">
                        {{ $mhs->angkatan }}
                    </span>
                </div>

            </div>

        </section>

        {{-- Riwayat akademik --}}
        <section class="mt-7">

            <div class="mb-3">
                <h3 class="section-title">
                    Riwayat Akademik
                </h3>

                <p class="subtitle">
                    Daftar mata kuliah yang pernah diambil beserta nilai akademik.
                </p>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tahun Ajaran</th>
                            <th>Semester</th>
                            <th>Kode MK</th>
                            <th>Nama Mata Kuliah</th>
                            <th class="text-center">SKS</th>
                            <th class="text-center">Nilai Angka</th>
                            <th class="text-center">Nilai Huruf</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($grup as $g)

                            @foreach ($g['baris'] as $b)

                                <tr>
                                    <td>{{ $b->nomor }}</td>
                                    <td>{{ $b->tahun_ajaran }}</td>
                                    <td>{{ $b->semester }}</td>
                                    <td class="font-mono">{{ $b->kode_mk }}</td>
                                    <td class="font-medium text-slate-800">
                                        {{ $b->nama_mk }}
                                    </td>
                                    <td class="text-center">{{ $b->sks }}</td>
                                    <td class="text-center">{{ $b->nilai_tampil }}</td>

                                    <td class="text-center">
                                        @if ($b->huruf !== '-')
                                            <span class="grade-badge">
                                                {{ $b->huruf }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>

                            @endforeach

                            {{-- Total setiap semester --}}
                            <tr class="semester-total">

                                <td colspan="5" class="text-right">
                                    Total Semester
                                    {{ $g['tahun_ajaran'] }}
                                    {{ $g['semester'] }}
                                    ({{ $g['total_mk'] }} MK)
                                </td>

                                <td class="text-center">
                                    {{ $g['total_sks'] }}
                                </td>

                                <td colspan="2">
                                    Rata-rata tertimbang:
                                    {{ Nilai::tampil($g['rata']->rata_rata_tertimbang ?? null) }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty">
                                    Mahasiswa ini belum memiliki riwayat KRS.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        {{-- Ringkasan akademik keseluruhan --}}
        <section class="mt-7">

            <h3 class="section-title">
                Ringkasan Akademik Keseluruhan
            </h3>

            <div class="summary-grid">

                {{-- Rekapitulasi akademik --}}
                <div class="summary-card">

                    <h4 class="mb-3 font-semibold text-slate-800">
                        Rekapitulasi Akademik
                    </h4>

                    <div class="summary-row">
                        <span>Total Mata Kuliah</span>
                        <strong>{{ $totalMk }}</strong>
                    </div>

                    <div class="summary-row">
                        <span>Total SKS Keseluruhan</span>
                        <strong>{{ $totalSks }}</strong>
                    </div>

                    <div class="summary-row">
                        <span>SKS yang Sudah Dinilai</span>
                        <strong>
                            {{ (int) ($rataKeseluruhan->sks_dinilai ?? 0) }}
                        </strong>
                    </div>

                    <div class="summary-row">
                        <span>Rata-rata Tertimbang SKS</span>
                        <strong>
                            {{ Nilai::tampil($rataKeseluruhan->rata_rata_tertimbang ?? null) }}
                        </strong>
                    </div>

                    <p class="mt-3 text-xs leading-relaxed text-slate-500">
                        Rata-rata tertimbang =
                        Σ (Nilai Angka × SKS) ÷ Σ SKS.
                        Perhitungan hanya menggunakan mata kuliah
                        yang sudah memiliki nilai.
                    </p>

                </div>

                {{-- Keterangan nilai --}}
                <div class="summary-card">

                    <h4 class="font-semibold text-slate-800">
                        Keterangan Nilai Huruf
                    </h4>

                    <p class="mt-1 text-xs text-slate-500">
                        Konversi nilai angka ke nilai huruf.
                    </p>

                    <div class="grade-legend">

                        @foreach (Nilai::legenda() as $huruf => $rentang)

                            <div class="legend-item">
                                <span class="legend-letter">
                                    {{ $huruf }}
                                </span>

                                <span class="text-slate-600">
                                    {{ $rentang }}
                                </span>
                            </div>

                        @endforeach

                    </div>

                    <p class="mt-4 text-xs text-slate-500">
                        Tanda "-" menunjukkan nilai belum diinput.
                    </p>

                </div>

            </div>

        </section>

        {{-- Footer dokumen --}}
        <footer class="document-footer">
            Dicetak:
            {{ now()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}
            WIB
        </footer>

    </article>

</div>

@endsection
