
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dosen - SiAkad</title>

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

        input {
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
    <h1>Tambah Dosen</h1>
    <p>Silakan masukkan data dosen baru.</p>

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

    <form action="{{ route('dosen.store') }}" method="POST">
        @csrf

        <label for="nidn">NIDN</label>
        <input
            type="text"
            id="nidn"
            name="nidn"
            maxlength="10"
            value="{{ old('nidn') }}"
            placeholder="Contoh: 0012345678"
            required
        >

        <label for="nama_dosen">Nama Dosen</label>
        <input
            type="text"
            id="nama_dosen"
            name="nama_dosen"
            maxlength="60"
            value="{{ old('nama_dosen') }}"
            placeholder="Masukkan nama dosen"
            required
        >

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            maxlength="60"
            value="{{ old('email') }}"
            placeholder="Contoh: dosen@unesa.ac.id"
        >

        <button type="submit">Simpan Dosen</button>

        <a href="{{ route('dosen.index') }}" class="back">
            Kembali
        </a>
    </form>
</div>

</body>
</html>
