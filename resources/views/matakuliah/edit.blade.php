<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Kuliah - SiAkad</title>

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
    <h1>Edit Mata Kuliah</h1>
    <p>Silakan perbarui informasi mata kuliah.</p>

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

    <form
        action="{{ route('matakuliah.update', $matakuliah->kode_mk) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <label for="kode_mk">Kode Mata Kuliah</label>
        <input
            type="text"
            id="kode_mk"
            name="kode_mk"
            maxlength="7"
            value="{{ old('kode_mk', $matakuliah->kode_mk) }}"
            required
        >

        <label for="nama_mk">Nama Mata Kuliah</label>
        <input
            type="text"
            id="nama_mk"
            name="nama_mk"
            maxlength="60"
            value="{{ old('nama_mk', $matakuliah->nama_mk) }}"
            placeholder="Masukkan nama mata kuliah"
            required
        >

        <label for="sks">Jumlah SKS</label>
        <input
            type="number"
            id="sks"
            name="sks"
            min="1"
            max="255"
            value="{{ old('sks', $matakuliah->sks) }}"
            required
        >

        <label for="nidn">Dosen Pengampu</label>
        <select id="nidn" name="nidn" required>
            <option value="">-- Pilih Dosen Pengampu --</option>

            @foreach ($dosen as $item)
                <option
                    value="{{ $item->nidn }}"
                    {{ old('nidn', $matakuliah->nidn) == $item->nidn ? 'selected' : '' }}
                >
                    {{ $item->nama_dosen }} ({{ $item->nidn }})
                </option>
            @endforeach
        </select>

        <button type="submit">Update Mata Kuliah</button>

        <a href="{{ route('matakuliah.index') }}" class="back">
            Kembali
        </a>
    </form>
</div>

</body>
</html>
