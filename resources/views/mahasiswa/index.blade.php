{{-- Menggunakan layout utama SiAkad --}}
@extends('layout.app')

{{-- Mengatur judul halaman --}}
@section('title', 'Data Mahasiswa')

{{-- CSS khusus halaman mahasiswa --}}
@push('head')
<style>
    /* Membatasi CSS agar hanya memengaruhi halaman mahasiswa */
    .mahasiswa-page {
        color: #26364a;
    }

    /* Mengatur posisi judul dan tombol tambah */
    .mahasiswa-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .mahasiswa-page .page-title {
        font-size: 1.7rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .mahasiswa-page .subtitle {
        color: #64748b;
        font-size: 14px;
    }

    /* Wadah utama tabel mahasiswa */
    .mahasiswa-page .content-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 5px rgba(0,0,0,.04);
    }

    /* Pengaturan umum tombol */
    .mahasiswa-page .btn {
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

    /* Tombol tambah mahasiswa */
    .mahasiswa-page .btn-add {
        background: #6d28d9;
        color: white;
    }

    .mahasiswa-page .btn-add:hover {
        background: #5b21b6;
    }

    /* Tombol edit */
    .mahasiswa-page .btn-edit {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .mahasiswa-page .btn-edit:hover {
        background: #bfdbfe;
    }

    /* Tombol hapus */
    .mahasiswa-page .btn-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .mahasiswa-page .btn-delete:hover {
        background: #fecaca;
    }

    /* Tampilan notifikasi berhasil dan gagal */
    .mahasiswa-page .alert {
        padding: 13px 15px;
        border-radius: 7px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .mahasiswa-page .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .mahasiswa-page .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    /* Membuat tabel responsif */
    .mahasiswa-page .table-wrapper {
        overflow-x: auto;
    }

    .mahasiswa-page table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .mahasiswa-page th,
    .mahasiswa-page td {
        padding: 13px 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 13px;
    }

    .mahasiswa-page th {
        background: #f3f0ff;
        color: #5b21b6;
        font-weight: 700;
    }

    .mahasiswa-page tbody tr:hover {
        background: #faf9ff;
    }

    /* Menjaga tombol aksi tetap sejajar */
    .mahasiswa-page .action-form {
        display: inline;
    }

    .mahasiswa-page .action-cell {
        white-space: nowrap;
    }

    /* Pesan ketika belum ada data */
    .mahasiswa-page .empty {
        text-align: center;
        color: #64748b;
        padding: 25px;
    }

    /* Penyesuaian untuk layar kecil */
    @media (max-width: 640px) {
        .mahasiswa-page .content-card {
            padding: 15px;
        }

        .mahasiswa-page .page-header {
            align-items: flex-start;
        }
    }
</style>
@endpush

{{-- Awal konten halaman mahasiswa --}}
@section('content')

<div class="mahasiswa-page">

    {{-- Judul halaman dan tombol tambah --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">Data Mahasiswa</h1>

            <p class="subtitle">
                Kelola data mahasiswa Sistem Informasi Akademik
            </p>
        </div>

        {{-- Menuju halaman form tambah mahasiswa --}}
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-add">
            + Tambah Mahasiswa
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

        {{-- Tabel untuk menampilkan seluruh mahasiswa --}}
        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Mengulang data mahasiswa dari controller --}}
                    @forelse ($mahasiswa as $index => $mhs)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $mhs->nim }}</td>

                            <td>{{ $mhs->nama }}</td>

                            <td>{{ $mhs->prodi }}</td>

                            <td>{{ $mhs->angkatan }}</td>

                            <td class="action-cell">

                                {{-- Menuju halaman edit berdasarkan NIM --}}
                                <a href="{{ route('mahasiswa.edit', $mhs->nim) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                {{-- Form untuk menghapus mahasiswa --}}
                                <form
                                    action="{{ route('mahasiswa.destroy', $mhs->nim) }}"
                                    method="POST"
                                    class="action-form"
                                    onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">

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

                        {{-- Ditampilkan jika belum ada mahasiswa --}}
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data mahasiswa.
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