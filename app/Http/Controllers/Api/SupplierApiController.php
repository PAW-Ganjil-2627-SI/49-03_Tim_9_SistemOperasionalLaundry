<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierApiController extends Controller
{
    // Menampilkan semua data supplier
    public function index()
    {
        $supplier = Supplier::all();

        return response()->json([
            'success' => true,
            'message' => 'Data supplier berhasil ditampilkan',
            'data' => $supplier
        ], 200);
    }

    // Menampilkan detail supplier
    public function show($id)
    {
        $supplier = Supplier::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail supplier berhasil ditampilkan',
            'data' => $supplier
        ], 200);
    }

    // Menambahkan supplier
    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'nama_produk' => 'required|string|max:100'
        ]);

        $supplier = Supplier::create($request->only([
            'nama_supplier',
            'alamat',
            'no_telp',
            'nama_produk'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Supplier berhasil ditambahkan',
            'data' => $supplier
        ], 201);
    }

    // Memperbarui supplier
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'nama_produk' => 'required|string|max:100'
        ]);

        $supplier = Supplier::findOrFail($id);

        $supplier->update($request->only([
            'nama_supplier',
            'alamat',
            'no_telp',
            'nama_produk'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Supplier berhasil diperbarui',
            'data' => $supplier
        ], 200);
    }

    // Menghapus supplier
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);

        $supplier->delete();

        return response()->json([
            'success' => true,
            'message' => 'Supplier berhasil dihapus'
        ], 200);
    }
}
