{{-- Menggunakan layout utama SiAkad --}}
@extends('layout.app')

{{-- Mengatur judul halaman --}}
@section('title', 'Data Dosen')

{{-- CSS khusus halaman dosen --}}
@push('head')
<style>
    /* Membatasi CSS agar hanya memengaruhi halaman dosen */
    .dosen-page {
        color: #26364a;
    }

    /* Mengatur posisi judul dan tombol tambah */
    .dosen-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .dosen-page .page-title {
        font-size: 1.7rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .dosen-page .subtitle {
        color: #64748b;
        font-size: 14px;
    }

    /* Wadah utama tabel dosen */
    .dosen-page .content-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 5px rgba(0,0,0,.04);
    }

    /* Pengaturan umum tombol */
    .dosen-page .btn {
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

    /* Tombol tambah dosen */
    .dosen-page .btn-add {
        background: #6d28d9;
        color: white;
    }

    .dosen-page .btn-add:hover {
        background: #5b21b6;
    }

    /* Tombol edit */
    .dosen-page .btn-edit {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .dosen-page .btn-edit:hover {
        background: #bfdbfe;
    }

    /* Tombol hapus */
    .dosen-page .btn-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .dosen-page .btn-delete:hover {
        background: #fecaca;
    }

    /* Tampilan notifikasi berhasil dan gagal */
    .dosen-page .alert {
        padding: 13px 15px;
        border-radius: 7px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .dosen-page .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .dosen-page .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    /* Membuat tabel responsif */
    .dosen-page .table-wrapper {
        overflow-x: auto;
    }

    .dosen-page table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .dosen-page th,
    .dosen-page td {
        padding: 13px 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 13px;
    }

    .dosen-page th {
        background: #f3f0ff;
        color: #5b21b6;
        font-weight: 700;
    }

    .dosen-page tbody tr:hover {
        background: #faf9ff;
    }

    /* Menjaga tombol aksi tetap sejajar */
    .dosen-page .action-form {
        display: inline;
    }

    .dosen-page .action-cell {
        white-space: nowrap;
    }

    /* Pesan ketika belum ada data */
    .dosen-page .empty {
        text-align: center;
        color: #64748b;
        padding: 25px;
    }

    /* Penyesuaian tampilan untuk layar kecil */
    @media (max-width: 640px) {
        .dosen-page .content-card {
            padding: 15px;
        }

        .dosen-page .page-header {
            align-items: flex-start;
        }
    }
</style>
@endpush

{{-- Awal konten halaman dosen --}}
@section('content')

<div class="dosen-page">

    {{-- Judul halaman dan tombol tambah --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">Data Dosen</h1>

            <p class="subtitle">
                Kelola data dosen yang terdaftar dalam sistem akademik.
            </p>
        </div>

        {{-- Menuju halaman form tambah dosen --}}
        <a href="{{ route('dosen.create') }}" class="btn btn-add">
            + Tambah Dosen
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

        {{-- Tabel untuk menampilkan seluruh data dosen --}}
        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIDN</th>
                        <th>Nama Dosen</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Mengulang data dosen dari controller --}}
                    @forelse ($dosen as $item)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->nidn }}</td>

                            <td>{{ $item->nama_dosen }}</td>

                            <td>{{ $item->email ?? '-' }}</td>

                            <td class="action-cell">

                                {{-- Menuju halaman edit berdasarkan NIDN --}}
                                <a href="{{ route('dosen.edit', $item->nidn) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                {{-- Form untuk menghapus data dosen --}}
                                <form
                                    action="{{ route('dosen.destroy', $item->nidn) }}"
                                    method="POST"
                                    class="action-form"
                                    onsubmit="return confirm('Yakin ingin menghapus dosen ini?')">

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

                        {{-- Ditampilkan jika belum ada data dosen --}}
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada data dosen.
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
