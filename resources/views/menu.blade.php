<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Modul</title>
</head>
<body>
    <h1>Modul Data Pelanggan</h1>
    <img src="{{ asset('laundry.jpg') }}" alt="laundry" width="500" height="333">
    <br><br>
    <button><a href="{{ route('pelanggan.index') }}">Data Pelanggan</a></button>
    <br><br>
    <button><a href="{{ route('pelanggan.create') }}">Pengimputan</a></button>
</body>
</html>