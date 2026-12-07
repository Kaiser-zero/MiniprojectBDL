<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - SiAkad</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #26364a;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 9px 13px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-add {
            background: #26364a;
            color: white;
            margin-bottom: 15px;
        }

        .btn-edit {
            background: #2563eb;
            color: white;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 6px;
            margin: 15px 0;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #26364a;
            color: white;
        }

        tr:hover {
            background: #f1f5f9;
        }

        .action-form {
            display: inline;
        }

        .action-cell {
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Data Mahasiswa</h1>
    <p class="subtitle">Sistem Informasi Akademik (SiAkad)</p>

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

    {{-- Tombol tambah mahasiswa --}}
    <a href="{{ route('mahasiswa.create') }}"
       class="btn btn-add">
        + Tambah Mahasiswa
    </a>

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
            @forelse ($mahasiswa as $index => $mhs)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->prodi }}</td>
                    <td>{{ $mhs->angkatan }}</td>

                    <td class="action-cell">

                        {{-- Tombol edit --}}
                        <a href="{{ route('mahasiswa.edit', $mhs->nim) }}"
                           class="btn btn-edit">
                            Edit
                        </a>

                        {{-- Tombol hapus --}}
                        <form
                            action="{{ route('mahasiswa.destroy', $mhs->nim) }}"
                            method="POST"
                            class="action-form"
                            onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-delete">
                                Hapus
                            </button>

                        </form>

                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" class="empty">
                        Belum ada data mahasiswa.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
