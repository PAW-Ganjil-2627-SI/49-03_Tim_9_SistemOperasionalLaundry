```php
@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')

<div class="judul">
    <h1>Sistem Operasional Laundry</h1>
    <h3>Data Pengelolaan Supplier Deterjen</h3>
</div>

@if(session('success'))
    <div class="card">
        <p>{{ session('success') }}</p>
    </div>
@endif

@if($errors->any())
    <div class="card">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(auth()->user()->role === 'admin')
<div class="card">
    <h3>{{ isset($editData) ? 'Edit Data Supplier' : 'Tambah Data Supplier Baru' }}</h3>

    <form action="{{ isset($editData) ? route('supplier.update', $editData->id) : route('supplier.store') }}" method="POST">
        @csrf

        @if(isset($editData))
            @method('PUT')
        @endif

        <div class="form-group">
            <label>Nama Supplier:</label>
            <input type="text" name="nama_supplier" value="{{ old('nama_supplier', $editData->nama_supplier ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Alamat:</label>
            <input type="text" name="alamat" value="{{ old('alamat', $editData->alamat ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>No. Telp:</label>
            <input type="text" name="no_telp" value="{{ old('no_telp', $editData->no_telp ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Nama Produk:</label>
            <input type="text" name="nama_produk" value="{{ old('nama_produk', $editData->nama_produk ?? '') }}" required>
        </div>

        <button type="submit" class="btn-primary">
            {{ isset($editData) ? 'Simpan Perubahan' : 'Simpan Supplier' }}
        </button>

        @if(isset($editData))
            <a href="{{ route('supplier.index') }}" class="btn-danger cancel-link">Batal</a>
        @endif
    </form>
</div>
@endif

<div class="card" style="margin-top:20px;">
    <h3>Tabel Data Supplier</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Supplier</th>
                <th>Alamat</th>
                <th>No. Telp</th>
                <th>Nama Produk</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($supplier as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->nama_supplier }}</td>
                <td>{{ $row->alamat }}</td>
                <td>{{ $row->no_telp }}</td>
                <td>{{ $row->nama_produk }}</td>

                @if(auth()->user()->role === 'admin')
                <td>
                    <a href="{{ route('supplier.edit', $row->id) }}" class="btn-warning">Edit</a>

                    <form action="{{ route('supplier.destroy', $row->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data supplier ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
                @endif
            </tr>

            @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" style="text-align:center;">
                    Belum ada data supplier.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
```