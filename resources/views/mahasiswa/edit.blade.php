<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - SiAkad</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #26364a;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button {
            background: #26364a;
            color: white;
        }

        .back {
            background: #ddd;
            color: #222;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Edit Mahasiswa</h1>
    <p>Silakan perbarui informasi mahasiswa.</p>

    @if ($errors->any())
        <div class="alert">
            <strong>Periksa kembali input kamu:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswa.update', $mahasiswa->nim) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label for="nim">NIM</label>
        <input
            type="text"
            id="nim"
            name="nim"
            maxlength="9"
            value="{{ old('nim', $mahasiswa->nim) }}"
            required
        >

        <label for="nama">Nama Mahasiswa</label>
        <input
            type="text"
            id="nama"
            name="nama"
            maxlength="60"
            value="{{ old('nama', $mahasiswa->nama) }}"
            required
        >

        <label for="prodi">Program Studi</label>
        <select id="prodi" name="prodi" required>
            <option value="">-- Pilih Program Studi --</option>

            <option value="Teknik Informatika"
                {{ old('prodi', $mahasiswa->prodi) == 'Teknik Informatika' ? 'selected' : '' }}>
                Teknik Informatika
            </option>

            <option value="Sistem Informasi"
                {{ old('prodi', $mahasiswa->prodi) == 'Sistem Informasi' ? 'selected' : '' }}>
                Sistem Informasi
            </option>
        </select>

        <label for="angkatan">Angkatan</label>
        <input
            type="number"
            id="angkatan"
            name="angkatan"
            min="2000"
            max="2100"
            value="{{ old('angkatan', $mahasiswa->angkatan) }}"
            required
        >

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('mahasiswa.index') }}" class="back">
            Kembali
        </a>

    </form>
</div>

</body>
</html>
