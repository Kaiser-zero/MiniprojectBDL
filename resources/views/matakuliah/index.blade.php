<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Kuliah - SiAkad</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #26364a;
        }

        .add {
            display: inline-block;
            margin: 15px 0;
            padding: 11px 18px;
            background: #26364a;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #26364a;
            color: white;
        }

        tr:nth-child(even) {
            background: #f4f6f9;
        }

        .edit, .delete {
            display: inline-block;
            padding: 7px 12px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .edit {
            background: #2563eb;
            color: white;
        }

        .delete {
            background: #dc2626;
            color: white;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .empty {
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Data Mata Kuliah</h1>
    <p>Daftar mata kuliah yang tersedia dalam sistem akademik.</p>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('matakuliah.create') }}" class="add">
        + Tambah Mata Kuliah
    </a>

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
            @forelse ($matakuliah as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_mk }}</td>
                    <td>{{ $item->nama_mk }}</td>
                    <td>{{ $item->sks }}</td>
                    <td>{{ $item->dosen?->nama_dosen ?? '-' }}</td>
                    <td>
                        <a
                            href="{{ route('matakuliah.edit', $item->kode_mk) }}"
                            class="edit"
                        >
                            Edit
                        </a>

                        <form
                            action="{{ route('matakuliah.destroy', $item->kode_mk) }}"
                            method="POST"
                            style="display: inline;"
                            onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        Belum ada data mata kuliah.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
