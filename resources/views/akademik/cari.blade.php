{{-- Menggunakan layout utama SiAkad --}}
@extends('layout.app')

{{-- Judul halaman mengikuti menu yang sedang dibuka --}}
@section('title', $judul)

{{-- CSS khusus halaman pencarian akademik --}}
@push('head')
<style>
    .akademik-cari {
        color: #26364a;
    }

    .akademik-cari .page-title {
        font-size: 1.7rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .akademik-cari .subtitle {
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
    }

    /* Wadah pencarian dan tabel */
    .akademik-cari .content-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 2px 5px rgba(0,0,0,.04);
        overflow: hidden;
    }

    /* Input pencarian */
    .akademik-cari .search-input {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        padding: 11px 13px;
        font-size: 13px;
        outline: none;
    }

    .akademik-cari .search-input:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 2px rgba(124,58,237,.12);
    }

    /* Tombol cari */
    .akademik-cari .btn-search {
        background: #6d28d9;
        color: white;
        padding: 11px 22px;
        border-radius: 7px;
        border: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .akademik-cari .btn-search:hover {
        background: #5b21b6;
    }

    /* Tombol membuka profil atau transkrip */
    .akademik-cari .btn-open {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 7px;
        background: #ede9fe;
        color: #6d28d9;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .akademik-cari .btn-open:hover {
        background: #ddd6fe;
    }

    /* Notifikasi kesalahan */
    .akademik-cari .alert-error {
        padding: 13px 15px;
        border-radius: 7px;
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
        font-size: 13px;
    }

    /* Informasi jumlah hasil pencarian */
    .akademik-cari .result-info {
        padding: 15px 20px;
        border-bottom: 1px solid #e5e7eb;
        color: #64748b;
        font-size: 13px;
    }

    /* Tabel mahasiswa */
    .akademik-cari .table-wrapper {
        overflow-x: auto;
    }

    .akademik-cari table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .akademik-cari th,
    .akademik-cari td {
        padding: 14px 18px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 13px;
    }

    .akademik-cari th {
        background: #f3f0ff;
        color: #5b21b6;
        font-weight: 700;
    }

    .akademik-cari tbody tr:hover {
        background: #faf9ff;
    }

    .akademik-cari .nim {
        font-family: monospace;
        color: #475569;
    }

    /* Pesan ketika hasil pencarian kosong */
    .akademik-cari .empty {
        padding: 40px 20px;
        text-align: center;
        color: #64748b;
        font-size: 13px;
    }

    /* Penyesuaian layar kecil */
    @media (max-width: 640px) {
        .akademik-cari .search-form {
            flex-direction: column;
        }

        .akademik-cari .btn-search {
            width: 100%;
        }
    }
</style>
@endpush

{{-- Awal konten halaman pencarian --}}
@section('content')

<div class="akademik-cari mx-auto max-w-6xl space-y-5">

    {{-- Judul halaman --}}
    <div>
        <h1 class="page-title">{{ $judul }} Mahasiswa</h1>

        <p class="subtitle">
            Cari mahasiswa berdasarkan NIM atau nama, kemudian pilih untuk membuka
            {{ strtolower($judul) }}.
        </p>
    </div>

    {{-- Form pencarian mahasiswa --}}
    <div class="content-card p-5">

        <h2 class="mb-1 text-base font-bold">
            Pencarian Mahasiswa
        </h2>

        <p class="subtitle">
            Masukkan NIM atau nama mahasiswa yang ingin dicari.
        </p>

        <form method="GET"
              action="{{ route($routeCari) }}"
              class="search-form mt-4 flex items-center gap-3">

            {{-- Kata kunci pencarian --}}
            <input
                type="text"
                name="q"
                value="{{ $kata }}"
                maxlength="60"
                autofocus
                placeholder="Masukkan NIM atau nama mahasiswa..."
                class="search-input"
            >

            {{-- Menjalankan pencarian --}}
            <button type="submit" class="btn-search">
                Cari
            </button>

        </form>

    </div>

    {{-- Notifikasi jika pencarian gagal --}}
    @if ($galat)
        <div class="alert-error" role="alert">
            <strong>Pencarian gagal!</strong>
            {{ $galat }}
        </div>
    @endif

    {{-- Daftar hasil pencarian --}}
    <div class="content-card">

        {{-- Informasi jumlah hasil --}}
        <div class="result-info">
            @if ($kata !== '')
                Ditemukan <strong>{{ count($hasil) }}</strong>
                hasil untuk "<strong>{{ $kata }}</strong>"
            @else
                Daftar mahasiswa terdaftar:
                <strong>{{ count($hasil) }} mahasiswa</strong>
            @endif
        </div>

        {{-- Memeriksa apakah hasil pencarian tersedia --}}
        @if (count($hasil) === 0)

            <div class="empty">
                <div class="mb-2 text-base font-semibold text-slate-700">
                    Mahasiswa Tidak Ditemukan
                </div>

                Tidak ada mahasiswa yang cocok
                {{ $kata !== '' ? 'dengan "' . $kata . '"' : '' }}.
                Silakan coba kata kunci lainnya.
            </div>

        @else

            {{-- Tabel hasil pencarian --}}
            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Program Studi</th>
                            <th>Angkatan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        {{-- Menampilkan setiap mahasiswa --}}
                        @foreach ($hasil as $m)

                            <tr>
                                <td class="nim">
                                    {{ $m->nim }}
                                </td>

                                <td class="font-semibold text-slate-800">
                                    {{ $m->nama }}
                                </td>

                                <td>
                                    {{ $m->nama_prodi }}
                                </td>

                                <td>
                                    {{ $m->angkatan }}
                                </td>

                                <td class="text-right">

                                    {{-- Membuka profil atau transkrip berdasarkan menu --}}
                                    <a href="{{ route($routeTujuan, $m->nim) }}"
                                       class="btn-open">
                                        Buka {{ $judul }}
                                    </a>

                                </td>
                            </tr>

                        @endforeach

                    </tbody>
                </table>

            </div>

        @endif

    </div>

</div>

@endsection
