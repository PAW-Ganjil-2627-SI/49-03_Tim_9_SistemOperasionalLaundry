<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BahanPembersih;
use Illuminate\Http\Request;

class BahanPembersihApiController extends Controller
{
    public function index()
    {
        $bahan = BahanPembersih::all();

        return response()->json([
            'success' => true,
            'message' => 'Data bahan pembersih berhasil ditampilkan',
            'data' => $bahan
        ], 200);
    }

    public function show($id)
    {
        $bahan = BahanPembersih::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail bahan pembersih berhasil ditampilkan',
            'data' => $bahan
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:200',
            'jenis_bahan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'satuan_stok' => 'required|string|max:20'
        ]);

        $bahan = BahanPembersih::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Bahan pembersih berhasil ditambahkan',
            'data' => $bahan
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:200',
            'jenis_bahan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'satuan_stok' => 'required|string|max:20'
        ]);

        $bahan = BahanPembersih::findOrFail($id);

        $bahan->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Bahan pembersih berhasil diperbarui',
            'data' => $bahan
        ], 200);
    }

    public function destroy($id)
    {
        $bahan = BahanPembersih::findOrFail($id);

        $bahan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bahan pembersih berhasil dihapus'
        ], 200);
    }
}
