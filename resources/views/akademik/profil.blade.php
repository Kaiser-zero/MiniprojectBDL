{{-- Menggunakan layout utama SiAkad --}}
@extends('layout.app')

@section('title', 'Profil Akademik')

{{-- CSS khusus halaman Profil Akademik --}}
@push('head')
<style>
    .profil-page {
        color: #26364a;
    }

    .profil-page .page-title {
        font-size: 1.7rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .profil-page .subtitle {
        color: #64748b;
        font-size: 14px;
    }

    /* Kartu utama */
    .profil-page .content-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 2px 5px rgba(0,0,0,.04);
    }

    /* Tombol */
    .profil-page .btn {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
        cursor: pointer;
        border: none;
        text-align: center;
    }

    .profil-page .btn-primary {
        background: #6d28d9;
        color: white;
    }

    .profil-page .btn-primary:hover {
        background: #5b21b6;
    }

    /* Avatar mahasiswa */
    .profil-page .avatar {
        display: flex;
        width: 65px;
        height: 65px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #ede9fe;
        color: #6d28d9;
        font-size: 22px;
        font-weight: 700;
    }

    /* Nama mahasiswa */
    .profil-page .student-name {
        font-size: 20px;
        font-weight: 700;
        color: #26364a;
    }

    /* Susunan tiga kartu identitas */
    .profil-page .student-info {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
        margin-top: 22px;
    }

    /* Kartu informasi identitas */
    .profil-page .info-item {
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

    /* Label identitas */
    .profil-page .info-label {
        display: block;
        width: 100%;
        margin: 0;
        padding: 0;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .5px;
        line-height: 1.5;
    }

    /* Nilai tepat di bawah label */
    .profil-page .info-value {
        display: block;
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
        text-align: left;
        color: #26364a;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.6;
    }

    /* Ringkasan akademik */
    .profil-page .summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .profil-page .summary-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 2px 5px rgba(0,0,0,.04);
    }

    .profil-page .summary-label {
        color: #64748b;
        font-size: 12px;
        line-height: 1.5;
    }

    .profil-page .summary-value {
        margin-top: 8px;
        color: #26364a;
        font-size: 23px;
        font-weight: 700;
    }

    .profil-page .summary-purple {
        color: #6d28d9;
    }

    /* Judul bagian */
    .profil-page .section-title {
        color: #26364a;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    /* Form filter */
    .profil-page label {
        display: block;
        color: #475569;
        font-size: 13px;
        font-weight: 600;
    }

    .profil-page select {
        width: 100%;
        margin-top: 7px;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        background: white;
        color: #26364a;
        font-size: 13px;
        outline: none;
    }

    .profil-page select:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 2px rgba(124,58,237,.12);
    }

    /* Tabel KRS */
    .profil-page .table-wrapper {
        overflow-x: auto;
    }

    .profil-page table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
    }

    .profil-page th,
    .profil-page td {
        padding: 13px 14px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 13px;
    }

    .profil-page th {
        background: #f3f0ff;
        color: #5b21b6;
        font-weight: 700;
    }

    .profil-page tbody tr:hover {
        background: #faf9ff;
    }

    .profil-page .empty {
        padding: 30px;
        text-align: center;
        color: #64748b;
    }

    /* Badge nilai huruf */
    .profil-page .grade-badge {
        display: inline-block;
        min-width: 32px;
        padding: 4px 8px;
        border-radius: 20px;
        background: #ede9fe;
        color: #6d28d9;
        text-align: center;
        font-size: 12px;
        font-weight: 700;
    }

    /* Peringatan */
    .profil-page .alert-warning {
        padding: 13px 15px;
        border: 1px solid #fde68a;
        border-radius: 7px;
        background: #fffbeb;
        color: #92400e;
        font-size: 13px;
    }

    /* Perhitungan rata-rata */
    .profil-page .calculation-card {
        border: 1px solid #ddd6fe;
        border-radius: 12px;
        background: #f5f3ff;
        padding: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.7;
    }

    .profil-page .calculation-card h3 {
        color: #5b21b6;
        font-weight: 700;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .profil-page .calculation-list {
        margin-top: 13px;
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    /* Tampilan tablet dan desktop */
    @media (min-width: 640px) {
        .profil-page .student-info {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (min-width: 1024px) {
        .profil-page .summary-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    /* Tampilan perangkat mobile */
    @media (max-width: 640px) {
        .profil-page .content-card {
            padding: 16px;
        }

        .profil-page .student-name {
            font-size: 18px;
        }

        .profil-page .summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

{{-- Konten Profil Akademik --}}
@section('content')

@php
    // Membuat inisial mahasiswa dari dua kata pertama.
    $inisial = collect(preg_split('/\s+/', trim($mhs->nama)))
        ->filter()
        ->take(2)
        ->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))
        ->implode('');

    // Memeriksa apakah mahasiswa memiliki riwayat KRS.
    $adaKrs = count($daftarTahun) > 0;
@endphp

<div class="profil-page mx-auto max-w-6xl space-y-5">

    {{-- Navigasi kembali --}}
    <a href="{{ route('akademik.profil') }}"
       class="text-sm font-medium text-purple-700 hover:underline">
        &larr; Cari Mahasiswa Lain
    </a>

    {{-- Judul halaman --}}
    <div>
        <h1 class="page-title">Profil Akademik Mahasiswa</h1>
        <p class="subtitle">
            Informasi identitas, riwayat KRS, dan pencapaian akademik mahasiswa.
        </p>
    </div>

    {{-- Identitas mahasiswa --}}
    <section class="content-card">

        <div class="flex flex-col gap-5">

            {{-- Avatar, nama, dan tombol transkrip --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">

                <div class="avatar">
                    {{ $inisial }}
                </div>

                <div class="min-w-0 flex-1">
                    <h2 class="student-name">
                        {{ $mhs->nama }}
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Profil Akademik Mahasiswa
                    </p>
                </div>

                <a href="{{ route('akademik.transkrip.show', $mhs->nim) }}"
                   class="btn btn-primary">
                    Lihat Transkrip
                </a>

            </div>

            {{-- Informasi NIM, Prodi, dan Angkatan --}}
            <div class="student-info">

                {{-- NIM --}}
                <div class="info-item">
                    <span class="info-label">NIM</span>
                    <span class="info-value font-mono">{{ $mhs->nim }}</span>
                </div>

                {{-- Program Studi --}}
                <div class="info-item">
                    <span class="info-label">Program Studi</span>
                    <span class="info-value">{{ $mhs->nama_prodi ?? '-' }}</span>
                </div>

                {{-- Angkatan --}}
                <div class="info-item">
                    <span class="info-label">Angkatan</span>
                    <span class="info-value">{{ $mhs->angkatan }}</span>
                </div>

            </div>

        </div>
    </section>

    {{-- Peringatan filter --}}
    @if ($peringatan)
        <div class="alert-warning" role="alert">
            <strong>Perhatian:</strong>
            {{ $peringatan }}
        </div>
    @endif

    {{-- Kondisi jika belum memiliki KRS --}}
    @if (! $adaKrs)

        <section class="content-card text-center">
            <div class="py-8">
                <h3 class="mb-2 font-semibold text-slate-700">
                    Belum Ada Riwayat Akademik
                </h3>

                <p class="text-sm text-slate-500">
                    Mahasiswa ini belum memiliki data KRS.
                </p>
            </div>
        </section>

    @else

        {{-- Filter tahun ajaran dan semester --}}
        <section class="content-card">

            <h2 class="section-title">Filter Periode Akademik</h2>

            <p class="subtitle">
                Pilih tahun ajaran dan semester untuk melihat riwayat KRS.
            </p>

            <form method="GET"
                  action="{{ route('akademik.profil.show', $mhs->nim) }}"
                  class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end">

                <div class="flex-1">
                    <label for="tahun_ajaran">Tahun Ajaran</label>

                    <select id="tahun_ajaran" name="tahun_ajaran">
                        @foreach ($daftarTahun as $t)
                            <option value="{{ $t }}" @selected($t === $tahun)>
                                {{ $t }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1">
                    <label for="semester">Semester</label>

                    <select id="semester" name="semester">
                        @foreach (['Ganjil', 'Genap'] as $s)
                            <option value="{{ $s }}" @selected($s === $semester)>
                                {{ $s }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Tampilkan
                </button>

            </form>
        </section>

        {{-- Ringkasan akademik --}}
        <section>

            <div class="mb-3">
                <h2 class="section-title">Ringkasan Akademik</h2>
                <p class="subtitle">
                    Statistik akademik berdasarkan periode yang dipilih.
                </p>
            </div>

            <div class="summary-grid">

                <div class="summary-card">
                    <div class="summary-label">Periode Akademik</div>
                    <div class="mt-2 text-base font-bold text-slate-800">
                        {{ $tahun }} {{ $semester }}
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">Total Mata Kuliah</div>
                    <div class="summary-value">{{ $totalMk }}</div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">Total SKS Semester</div>
                    <div class="summary-value summary-purple">
                        {{ $totalSks }}
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-label">Rata-rata Tertimbang SKS</div>
                    <div class="summary-value summary-purple">
                        {{ \App\Support\Nilai::tampil($rataSemester->rata_rata_tertimbang ?? null) }}
                    </div>
                </div>

            </div>
        </section>

        {{-- Tabel KRS --}}
        <section class="content-card !p-0">

            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="section-title">Kartu Rencana Studi</h2>
                <p class="subtitle">
                    Daftar mata kuliah dan hasil akademik mahasiswa.
                </p>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode MK</th>
                            <th>Nama Mata Kuliah</th>
                            <th class="text-center">SKS</th>
                            <th class="text-center">Nilai Angka</th>
                            <th class="text-center">Nilai Huruf</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($krs as $i => $b)
                            <tr>
                                <td>{{ $i + 1 }}</td>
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
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Tidak ada KRS pada periode
                                    {{ $tahun }} {{ $semester }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if (count($krs) > 0)
                        <tfoot>
                            <tr class="bg-purple-50 font-semibold">
                                <td colspan="3" class="px-4 py-3 text-right">
                                    Total SKS
                                </td>

                                <td class="px-4 py-3 text-center text-purple-800">
                                    {{ $totalSks }}
                                </td>

                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </section>

        {{-- Perhitungan rata-rata tertimbang --}}
        <section class="calculation-card">

            <h3>Perhitungan Rata-rata Nilai Tertimbang SKS</h3>

            <p>
                Rata-rata tertimbang dihitung menggunakan rumus:
                <strong>Σ (Nilai Angka × SKS) ÷ Σ SKS</strong>.
            </p>

            <p class="mt-1">
                Hanya mata kuliah yang sudah memiliki nilai yang dihitung.
                Nilai kosong (NULL) tidak dianggap sebagai nilai nol.
            </p>

            <div class="calculation-list">

                {{-- Rata-rata semester --}}
                <div>
                    <span class="text-slate-500">
                        Semester {{ $tahun }} {{ $semester }}:
                    </span>

                    @if (($rataSemester->sks_dinilai ?? null) !== null)
                        {{ rtrim(rtrim(number_format((float) $rataSemester->total_bobot, 2, '.', ''), '0'), '.') }}
                        ÷ {{ (int) $rataSemester->sks_dinilai }} =
                    @endif

                    <strong class="text-purple-800">
                        {{ \App\Support\Nilai::tampil($rataSemester->rata_rata_tertimbang ?? null) }}
                    </strong>
                </div>

                {{-- Rata-rata keseluruhan --}}
                <div>
                    <span class="text-slate-500">
                        Keseluruhan riwayat nilai:
                    </span>

                    @if (($rataKeseluruhan->sks_dinilai ?? null) !== null)
                        {{ rtrim(rtrim(number_format((float) $rataKeseluruhan->total_bobot, 2, '.', ''), '0'), '.') }}
                        ÷ {{ (int) $rataKeseluruhan->sks_dinilai }} =
                    @endif

                    <strong class="text-purple-800">
                        {{ \App\Support\Nilai::tampil($rataKeseluruhan->rata_rata_tertimbang ?? null) }}
                    </strong>
                </div>

            </div>

            <p class="mt-4 border-t border-purple-200 pt-3 text-xs text-slate-500">
                Skala nilai yang digunakan adalah 0–100.
                Nilai rata-rata tertimbang ini berbeda dengan IPK
                pada skala 0–4.
            </p>

        </section>

    @endif

</div>

@endsection