<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 6px;
        }
        th {
            background-color: #d4d0d0;
        }
    </style>
</head>
<body>
    <h1>Pengelolaan Biodata Pelanggan</h1>


    @if(session('success_alert'))
        <script>
            alert('{{ session('success_alert') }}');
        </script>
    @endif

    <table style="width:100%">
        <thead>
            <tr>
                <th style="width:15%">ID</th>
                <th>Nama Pelanggan</th>
                <th>Nomor Telepon</th>
                <th>Catatan Penanganan Khusus Pakaian</th>
                <th style="width:15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if($pelanggans->count() > 0)
                @foreach($pelanggans as $row)
                <tr>
                    <td>{{ $row->id_pelanggan }}</td>
                    <td>{{ $row->nama_pelanggan }}</td>
                    <td>{{ $row->nomor_telepon }}</td>
                    <td>{{ $row->catatan_khusus }}</td>
                    <td>
                        <a href="{{ route('pelanggan.edit', $row->id_pelanggan) }}">Edit</a> |
                        <a href="{{ route('pelanggan.destroy', $row->id_pelanggan) }}" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5" style="text-align:center;">Belum ada data pelanggan.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <br>
    <button><a href="{{ route('pelanggan.create') }}">Tambah Data</a></button>
    <button><a href="{{ route('menu') }}">Menu</a></button>
</body>
</html>