<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengimputan Data Pelanggan</title>
</head>
<body>
    <h1>Pengimputan Data Pelanggan</h1>

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf
        <label for="id_pelanggan">ID Pelanggan:</label><br>
        <input type="text" id="id_pelanggan" name="id_pelanggan" placeholder="Contoh: CS-1003" required><br><br>

        <label for="nama_pelanggan">Nama Pelanggan:</label><br>
        <input type="text" id="nama_pelanggan" name="nama_pelanggan" required><br><br>

        <label for="nomor_telepon">No. Telepon:</label><br>
        <input type="text" id="nomor_telepon" name="nomor_telepon" required><br><br>

        <label for="catatan_khusus">Catatan Penanganan Khusus:</label><br>
        <textarea id="catatan_khusus" name="catatan_khusus" rows="4" cols="40"></textarea><br><br>

        <input type="submit" value="Simpan">
    </form>

    <br>
    <button><a href="{{ route('pelanggan.index') }}">Kembali ke Data Pelanggan</a></button>
</body>
</html>