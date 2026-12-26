<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mesin Cuci - Laundry</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #2563eb;
            margin-bottom: 5px;
        }

        .description {
            color: #666;
            margin-bottom: 25px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .user-info {
            color: #666;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-tambah {
            background: #2563eb;
            color: white;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
        }

        .btn-hapus {
            background: #dc2626;
            color: white;
        }

        .btn-logout {
            background: #e5e7eb;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .success {
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

@php $isAdmin = auth()->user()->role === 'admin'; @endphp

<div class="container">
    <h1>Sistem Operasional Laundry</h1>
    <p class="description">
        Digitalisasi manajemen usaha jasa pencucian dan perawatan pakaian.
    </p>

    <div class="topbar">
        <span class="user-info">
            Login sebagai: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})
        </span>
        
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-logout">Logout</button>
        </form>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($isAdmin)
        <a href="{{ route('mesincuci.create') }}" class="btn btn-tambah" style="margin-bottom:20px;">
            + Tambah Mesin Cuci
        </a>
    @endif

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>ID Mesin</th>
                <th>Nama Mesin Cuci</th>
                @if ($isAdmin)
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($mesincuci as $mesin)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $mesin->id }}</td>
                    <td>{{ $mesin->nama_mc001 }}</td>
                    @if ($isAdmin)
                        <td>
                            <a href="{{ route('mesincuci.edit', $mesin->id) }}"
                               class="btn btn-edit">
                                Edit
                            </a>

                            <form action="{{ route('mesincuci.destroy', $mesin->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-hapus">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $isAdmin ? 4 : 3 }}" style="text-align:center;">
                        Belum ada data mesin cuci.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>