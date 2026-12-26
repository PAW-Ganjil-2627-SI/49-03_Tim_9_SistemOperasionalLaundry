
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Mesin Cuci - Laundry</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #2563eb;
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

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            margin-top: 22px;
        }

        .btn-simpan {
            background: #2563eb;
            color: white;
        }

        .btn-kembali {
            background: #e5e7eb;
            color: #333;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>
        {{ isset($mesin) ? 'Edit Mesin Cuci' : 'Tambah Mesin Cuci' }}
    </h1>

    <p>Masukkan informasi mesin cuci di bawah ini.</p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ isset($mesin) ? route('mesincuci.update', $mesin->id) : route('mesincuci.store') }}"
        method="POST">

        @csrf

        @if (isset($mesin))
            @method('PUT')
        @endif

        <label for="nama_mc001">Nama Mesin Cuci</label>

        <input
            type="text"
            id="nama_mc001"
            name="nama_mc001"
            value="{{ old('nama_mc001', $mesin->nama_mc001 ?? '') }}"
            placeholder="Contoh: Mesin Cuci 001"
            required>

        <button type="submit" class="btn btn-simpan">
            {{ isset($mesin) ? 'Simpan Perubahan' : 'Tambah Data' }}
        </button>

        <a href="{{ route('mesincuci.index') }}" class="btn btn-kembali">
            Kembali
        </a>

        <div>
    <label>Kapasitas Mesin (kg)</label>
    <input
        type="number"
        name="kapasitas_kg"
        min="1"
        step="0.1"
        value="{{ old('kapasitas_kg', $mesin->kapasitas_kg ?? '') }}"
        required
    >
</div>

    </form>

</div>

</body>
</html>
    