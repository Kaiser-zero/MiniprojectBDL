{{-- Menggunakan layout utama SiAkad --}}
@extends('layout.app')

{{-- Mengatur judul halaman --}}
@section('title', 'KRS & Nilai')

{{-- CSS khusus halaman KRS --}}
@push('head')
<style>
    /* Membatasi CSS agar hanya memengaruhi halaman KRS */
    .krs-page {
        color: #26364a;
    }

    .krs-page .page-title {
        font-size: 1.7rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .krs-page .subtitle {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 24px;
    }

    /* Wadah setiap bagian halaman */
    .krs-page .content-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 2px 5px rgba(0,0,0,.04);
    }

    .krs-page .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #26364a;
        margin-bottom: 16px;
    }

    /* Mengatur label form */
    .krs-page label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
        color: #475569;
    }

    /* Mengatur input dan dropdown */
    .krs-page input,
    .krs-page select {
        border: 1px solid #d1d5db;
        border-radius: 7px;
        padding: 10px 12px;
        font-size: 13px;
        background: white;
        color: #26364a;
        outline: none;
    }

    .krs-page input:focus,
    .krs-page select:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 2px rgba(124,58,237,.12);
    }

    /* Tombol utama */
    .krs-page .btn {
        display: inline-block;
        padding: 10px 15px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .krs-page .btn-primary {
        background: #6d28d9;
        color: white;
    }

    .krs-page .btn-primary:hover {
        background: #5b21b6;
    }

    .krs-page .btn-save {
        background: #ede9fe;
        color: #6d28d9;
        padding: 7px 11px;
    }

    .krs-page .btn-save:hover {
        background: #ddd6fe;
    }

    /* Notifikasi berhasil dan gagal */
    .krs-page .alert {
        padding: 13px 15px;
        border-radius: 7px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    .krs-page .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .krs-page .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    /* Ringkasan mahasiswa */
    .krs-page .student-name {
        font-size: 17px;
        font-weight: 700;
        color: #26364a;
    }

    .krs-page .student-info {
        color: #64748b;
        font-size: 13px;
        margin-top: 5px;
    }

    /* Progress total SKS */
    .krs-page .progress-track {
        height: 9px;
        background: #f1f5f9;
        border-radius: 20px;
        overflow: hidden;
    }

    .krs-page .progress-bar {
        height: 100%;
        border-radius: 20px;
        transition: width .3s;
    }

    .krs-page .progress-normal {
        background: #7c3aed;
    }

    .krs-page .progress-full {
        background: #f59e0b;
    }

    /* Tabel KRS */
    .krs-page .table-wrapper {
        overflow-x: auto;
    }

    .krs-page table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .krs-page th,
    .krs-page td {
        padding: 13px 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 13px;
    }

    .krs-page th {
        background: #f3f0ff;
        color: #5b21b6;
        font-weight: 700;
    }

    .krs-page tbody tr:hover {
        background: #faf9ff;
    }

    /* Tampilan nilai yang belum diinput */
    .krs-page .grade-pending {
        color: #d97706;
        font-size: 12px;
        font-weight: 600;
    }

    /* Tombol hapus */
    .krs-page .btn-delete {
        color: #dc2626;
        font-size: 12px;
        font-weight: 600;
        background: transparent;
        border: none;
        cursor: pointer;
    }

    .krs-page .btn-delete:hover {
        text-decoration: underline;
    }

    /* Tampilan ketika data kosong */
    .krs-page .empty {
        text-align: center;
        color: #64748b;
        padding: 30px;
        font-size: 13px;
    }

    /* Penyesuaian perangkat mobile */
    @media (max-width: 640px) {
        .krs-page .content-card {
            padding: 15px;
        }
    }
</style>
@endpush

{{-- Awal konten halaman KRS --}}
@section('content')

<div class="krs-page">

    {{-- Judul halaman --}}
    <h1 class="page-title">Kartu Rencana Studi</h1>

    <p class="subtitle">
        Pilih mahasiswa dan semester, lalu kelola mata kuliah dan nilainya.
    </p>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success">
            <strong>Berhasil!</strong>
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if (session('error'))
        <div class="alert alert-error">
            <strong>Gagal!</strong>
            {{ session('error') }}
        </div>
    @endif

    {{-- Menampilkan kesalahan validasi --}}
    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin-top: 8px; padding-left: 20px; list-style: disc;">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form pemilihan mahasiswa dan semester --}}
    <form method="GET" action="{{ route('krs.index') }}"
          class="content-card grid gap-4 sm:grid-cols-2">

        <div>
            <label for="nim">Mahasiswa</label>

            <select id="nim" name="nim"
                    onchange="this.form.submit()"
                    class="w-full">

                <option value="">— Pilih mahasiswa —</option>

                {{-- Menampilkan daftar mahasiswa --}}
                @foreach ($mahasiswa as $m)
                    <option value="{{ $m->nim }}"
                        @selected($selected && $selected->nim === $m->nim)>
                        {{ $m->nim }} – {{ $m->nama }}
                    </option>
                @endforeach

            </select>
        </div>

        <div>
            <label for="semester">Semester</label>

            <select id="semester" name="semester"
                    onchange="this.form.submit()"
                    class="w-full">

                {{-- Menampilkan pilihan semester --}}
                @foreach ($semesterList as $s)
                    <option value="{{ $s }}" @selected($s === $semester)>
                        {{ $s }}
                    </option>
                @endforeach

            </select>
        </div>

        <noscript>
            <button type="submit" class="btn btn-primary">
                Tampilkan
            </button>
        </noscript>

    </form>

    {{-- Memeriksa apakah mahasiswa sudah dipilih --}}
    @if (! $selected)

        <div class="content-card empty">
            <div class="text-base font-semibold text-slate-700 mb-2">
                Belum Ada Mahasiswa Dipilih
            </div>

            Pilih mahasiswa terlebih dahulu untuk melihat atau mengisi KRS.
        </div>

    @else

        @php
            // Menghitung persentase penggunaan kuota SKS.
            $persen = $maxSks > 0
                ? min(100, round($totalSks / $maxSks * 100))
                : 0;

            // Memeriksa apakah kuota SKS sudah penuh.
            $penuh = $totalSks >= $maxSks;
        @endphp

        {{-- Ringkasan mahasiswa dan total SKS --}}
        <section class="content-card grid gap-5 md:grid-cols-2">

            <div>
                <div class="student-name">
                    {{ $selected->nama }}
                </div>

                <div class="student-info">
                    {{ $selected->nim }} · {{ $selected->prodi }}
                    · Angkatan {{ $selected->angkatan }}
                </div>

                <div class="student-info">
                    Semester {{ $semester }}
                </div>
            </div>

            {{-- Informasi total SKS --}}
            <div>

                <div class="mb-2 flex items-center justify-between text-sm">
                    <span class="font-semibold">Total SKS</span>

                    <span class="{{ $penuh ? 'text-amber-700' : 'text-purple-700' }}">
                        <strong class="text-xl">{{ $totalSks }}</strong>
                        / {{ $maxSks }} SKS
                    </span>
                </div>

                {{-- Progress bar penggunaan SKS --}}
                <div class="progress-track">
                    <div
                        class="progress-bar {{ $penuh ? 'progress-full' : 'progress-normal' }}"
                        style="width: {{ $persen }}%">
                    </div>
                </div>

                <div class="mt-2 text-xs text-slate-500">
                    Sisa kuota {{ max(0, $maxSks - $totalSks) }} SKS
                </div>

            </div>

        </section>

        {{-- Form menambahkan mata kuliah --}}
        <section class="content-card">

            <h2 class="section-title">
                Tambah Mata Kuliah
            </h2>

            {{-- Memeriksa ketersediaan mata kuliah --}}
            @if ($available->isEmpty())

                <div class="empty">
                    Semua mata kuliah sudah diambil pada semester ini.
                </div>

            @else

                <form method="POST" action="{{ route('krs.store') }}"
                      class="flex flex-col gap-3 sm:flex-row sm:items-center">

                    @csrf

                    {{-- Data mahasiswa dan semester dikirim secara tersembunyi --}}
                    <input type="hidden" name="nim" value="{{ $selected->nim }}">
                    <input type="hidden" name="semester" value="{{ $semester }}">

                    <div class="flex-1">
                        <label for="kode_mk">Mata Kuliah</label>

                        <select id="kode_mk" name="kode_mk" required
                                class="w-full">

                            <option value="" data-sks="0">
                                — Pilih mata kuliah —
                            </option>

                            {{-- Menampilkan mata kuliah yang belum diambil --}}
                            @foreach ($available as $mk)
                                <option
                                    value="{{ $mk->kode_mk }}"
                                    data-sks="{{ $mk->sks }}"
                                    @selected(old('kode_mk') === $mk->kode_mk)>

                                    {{ $mk->kode_mk }} – {{ $mk->nama_mk }}
                                    ({{ $mk->sks }} SKS) · {{ $mk->nama_dosen }}

                                </option>
                            @endforeach

                        </select>

                        {{-- Pratinjau total SKS sebelum disimpan --}}
                        <p id="preview" class="mt-2 min-h-5 text-xs text-slate-500"></p>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        + Tambahkan
                    </button>

                </form>

            @endif

        </section>

        {{-- Daftar mata kuliah yang sudah masuk KRS --}}
        <section class="content-card !p-0">

            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="section-title !mb-0">
                    Mata Kuliah yang Diambil
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Daftar mata kuliah dan pengelolaan nilai mahasiswa.
                </p>
            </div>

            {{-- Memeriksa apakah KRS masih kosong --}}
            @if ($krs->isEmpty())

                <div class="empty">
                    Belum ada mata kuliah pada KRS semester ini.
                </div>

            @else

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th class="text-right">SKS</th>
                                <th>Nilai Angka</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            {{-- Mengulang seluruh mata kuliah dalam KRS --}}
                            @foreach ($krs as $row)

                                <tr>

                                    <td class="font-mono text-xs">
                                        {{ $row->kode_mk }}
                                    </td>

                                    <td class="font-medium">
                                        {{ $row->nama_mk }}
                                    </td>

                                    <td class="text-slate-600">
                                        {{ $row->nama_dosen }}
                                    </td>

                                    <td class="text-right">
                                        {{ $row->sks }}
                                    </td>

                                    {{-- Form untuk memasukkan atau memperbarui nilai --}}
                                    <td>

                                        <form method="POST"
                                              action="{{ route('krs.nilai') }}"
                                              class="flex items-center gap-2">

                                            @csrf
                                            @method('PATCH')

                                            {{-- Identitas data KRS --}}
                                            <input type="hidden" name="nim" value="{{ $row->nim }}">
                                            <input type="hidden" name="kode_mk" value="{{ $row->kode_mk }}">
                                            <input type="hidden" name="semester" value="{{ $row->semester }}">

                                            {{-- Input nilai dengan rentang 0-100 --}}
                                            <input
                                                type="number"
                                                name="nilai_angka"
                                                step="0.01"
                                                min="0"
                                                max="100"
                                                value="{{ $row->nilai_angka !== null ? rtrim(rtrim($row->nilai_angka, '0'), '.') : '' }}"
                                                placeholder="Belum dinilai"
                                                aria-label="Nilai {{ $row->nama_mk }}"
                                                class="!w-28 !py-2">

                                            <button type="submit" class="btn btn-save">
                                                Simpan
                                            </button>

                                        </form>

                                        {{-- Keterangan jika nilai belum dimasukkan --}}
                                        @if ($row->nilai_angka === null)
                                            <span class="grade-pending">
                                                Menunggu Nilai
                                            </span>
                                        @endif

                                    </td>

                                    {{-- Tombol menghapus mata kuliah dari KRS --}}
                                    <td class="text-right">

                                        <form
                                            method="POST"
                                            action="{{ route('krs.destroy') }}"
                                            onsubmit="return confirm('Hapus {{ addslashes($row->nama_mk) }} dari KRS?')">

                                            @csrf
                                            @method('DELETE')

                                            <input type="hidden" name="nim" value="{{ $row->nim }}">
                                            <input type="hidden" name="kode_mk" value="{{ $row->kode_mk }}">
                                            <input type="hidden" name="semester" value="{{ $row->semester }}">

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                        {{-- Menampilkan total SKS seluruh mata kuliah --}}
                        <tfoot>
                            <tr class="bg-purple-50 font-semibold">
                                <td colspan="3" class="px-4 py-3 text-right">
                                    Total SKS
                                </td>

                                <td class="px-4 py-3 text-right">
                                    {{ $totalSks }}
                                </td>

                                <td colspan="2"></td>
                            </tr>
                        </tfoot>

                    </table>

                </div>

            @endif

        </section>

        {{-- JavaScript untuk pratinjau perhitungan SKS --}}
        <script>
            (function () {

                const select = document.getElementById('kode_mk');
                const preview = document.getElementById('preview');

                // Berhenti jika dropdown belum tersedia.
                if (!select || !preview) return;

                // Mengambil total SKS saat ini dan batas maksimal SKS.
                const current = {{ $totalSks }};
                const max = {{ $maxSks }};

                function update() {

                    // Mengambil SKS dari mata kuliah yang dipilih.
                    const sks = parseInt(
                        select.selectedOptions[0].dataset.sks || '0',
                        10
                    );

                    if (!sks) {
                        preview.textContent = '';
                        return;
                    }

                    // Menghitung total SKS setelah penambahan.
                    const total = current + sks;

                    preview.textContent =
                        'Total SKS setelah ditambah: ' + total + ' / ' + max
                        + (total > max
                            ? ' — melebihi batas, akan ditolak.'
                            : '');

                    // Memberikan warna berbeda jika melebihi batas.
                    preview.className =
                        'mt-2 min-h-5 text-xs '
                        + (total > max ? 'text-red-600' : 'text-slate-500');
                }

                // Memperbarui pratinjau ketika pilihan berubah.
                select.addEventListener('change', update);

                update();

            })();
        </script>

    @endif

</div>

@endsection