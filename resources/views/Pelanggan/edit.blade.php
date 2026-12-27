<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pelanggan</title>
</head>
<body>
    <h2>Edit Biodata Pelanggan</h2>

    <form action="{{ route('pelanggan.update') }}" method="POST">
        @csrf
        <input type="hidden" name="id_pelanggan" value="{{ $pelanggan->id_pelanggan }}">

        <label>Nama Pelanggan:</label><br>
        <input type="text" name="nama_pelanggan" value="{{ $pelanggan->nama_pelanggan }}" required><br><br>

        <label>Nomor Telepon:</label><br>
        <input type="text" name="nomor_telepon" value="{{ $pelanggan->nomor_telepon }}" required><br><br>

        <label>Catatan Penanganan Khusus:</label><br>
        <textarea name="catatan_khusus" rows="4" cols="40" required>{{ $pelanggan->catatan_khusus }}</textarea><br><br>

        <button type="submit">Simpan Perubahan</button>
        <button><a href="{{ route('pelanggan.index') }}">Batal</a></button>
    </form>
</body>
</html>