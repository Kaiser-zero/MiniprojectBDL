{{-- Menggunakan layout utama SiAkad --}}
@extends('layout.app')

{{-- Mengatur judul halaman --}}
@section('title', 'Data Mata Kuliah')

{{-- CSS khusus halaman mata kuliah --}}
@push('head')
<style>
    /* Membatasi CSS agar hanya memengaruhi halaman mata kuliah */
    .matakuliah-page {
        color: #26364a;
    }

    /* Mengatur posisi judul dan tombol tambah */
    .matakuliah-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .matakuliah-page .page-title {
        font-size: 1.7rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .matakuliah-page .subtitle {
        color: #64748b;
        font-size: 14px;
    }

    /* Wadah utama tabel mata kuliah */
    .matakuliah-page .content-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 5px rgba(0,0,0,.04);
    }

    /* Pengaturan umum tombol */
    .matakuliah-page .btn {
        display: inline-block;
        padding: 9px 14px;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    /* Tombol tambah mata kuliah */
    .matakuliah-page .btn-add {
        background: #6d28d9;
        color: white;
    }

    .matakuliah-page .btn-add:hover {
        background: #5b21b6;
    }

    /* Tombol edit */
    .matakuliah-page .btn-edit {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .matakuliah-page .btn-edit:hover {
        background: #bfdbfe;
    }

    /* Tombol hapus */
    .matakuliah-page .btn-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .matakuliah-page .btn-delete:hover {
        background: #fecaca;
    }

    /* Tampilan notifikasi berhasil dan gagal */
    .matakuliah-page .alert {
        padding: 13px 15px;
        border-radius: 7px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .matakuliah-page .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .matakuliah-page .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    /* Membuat tabel responsif */
    .matakuliah-page .table-wrapper {
        overflow-x: auto;
    }

    .matakuliah-page table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .matakuliah-page th,
    .matakuliah-page td {
        padding: 13px 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 13px;
    }

    .matakuliah-page th {
        background: #f3f0ff;
        color: #5b21b6;
        font-weight: 700;
    }

    .matakuliah-page tbody tr:hover {
        background: #faf9ff;
    }

    /* Menjaga tombol aksi tetap sejajar */
    .matakuliah-page .action-form {
        display: inline;
    }

    .matakuliah-page .action-cell {
        white-space: nowrap;
    }

    /* Pesan ketika belum ada data */
    .matakuliah-page .empty {
        text-align: center;
        color: #64748b;
        padding: 25px;
    }

    /* Label jumlah SKS */
    .matakuliah-page .sks-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #ede9fe;
        color: #6d28d9;
        font-size: 12px;
        font-weight: 600;
    }

    /* Penyesuaian tampilan untuk layar kecil */
    @media (max-width: 640px) {
        .matakuliah-page .content-card {
            padding: 15px;
        }

        .matakuliah-page .page-header {
            align-items: flex-start;
        }
    }
</style>
@endpush

{{-- Awal konten halaman mata kuliah --}}
@section('content')

<div class="matakuliah-page">

    {{-- Judul halaman dan tombol tambah --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">Data Mata Kuliah</h1>

            <p class="subtitle">
                Kelola daftar mata kuliah dan dosen pengampu dalam sistem akademik.
            </p>
        </div>

        {{-- Menuju halaman form tambah mata kuliah --}}
        <a href="{{ route('matakuliah.create') }}" class="btn btn-add">
            + Tambah Mata Kuliah
        </a>

    </div>

    <div class="content-card">

        {{-- Notifikasi ketika proses berhasil --}}
        @if (session('success'))
            <div class="alert alert-success">
                <strong>Berhasil!</strong>
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi ketika proses gagal --}}
        @if (session('error'))
            <div class="alert alert-error">
                <strong>Gagal!</strong>
                {{ session('error') }}
            </div>
        @endif

        {{-- Menampilkan pesan kesalahan validasi --}}
        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Terjadi kesalahan:</strong>

                <ul style="margin-top: 8px; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tabel untuk menampilkan seluruh mata kuliah --}}
        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Dosen Pengampu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Mengulang data mata kuliah dari controller --}}
                    @forelse ($matakuliah as $item)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->kode_mk }}</td>

                            <td>{{ $item->nama_mk }}</td>

                            <td>
                                <span class="sks-badge">
                                    {{ $item->sks }} SKS
                                </span>
                            </td>

                            {{-- Mengambil nama dosen melalui relasi --}}
                            <td>{{ $item->dosen?->nama_dosen ?? '-' }}</td>

                            <td class="action-cell">

                                {{-- Menuju halaman edit berdasarkan kode mata kuliah --}}
                                <a href="{{ route('matakuliah.edit', $item->kode_mk) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                {{-- Form untuk menghapus mata kuliah --}}
                                <form
                                    action="{{ route('matakuliah.destroy', $item->kode_mk) }}"
                                    method="POST"
                                    class="action-form"
                                    onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">

                                    {{-- Token keamanan Laravel --}}
                                    @csrf

                                    {{-- Mengubah POST menjadi DELETE --}}
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </td>
                        </tr>

                    @empty

                        {{-- Ditampilkan jika belum ada mata kuliah --}}
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data mata kuliah.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        {{-- Pagination dapat ditambahkan jika controller menggunakan paginate() --}}

    </div>

</div>

@endsection