<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananApiController extends Controller
{
    // Menampilkan semua data pesanan
    public function index()
    {
        $pesanan = Pesanan::all();

        return response()->json([
            'success' => true,
            'message' => 'Data pesanan berhasil ditampilkan',
            'data' => $pesanan
        ], 200);
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan berhasil ditampilkan',
            'data' => $pesanan
        ], 200);
    }

    // Menambahkan pesanan
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:20',
            'layanan' => 'required|string|max:50',
            'berat' => 'required|integer|min:1'
        ]);

        $pesanan = Pesanan::create($request->only([
            'nama',
            'whatsapp',
            'layanan',
            'berat'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil ditambahkan',
            'data' => $pesanan
        ], 201);
    }

    // Memperbarui pesanan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:20',
            'layanan' => 'required|string|max:50',
            'berat' => 'required|integer|min:1'
        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->update($request->only([
            'nama',
            'whatsapp',
            'layanan',
            'berat'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil diperbarui',
            'data' => $pesanan
        ], 200);
    }

    // Menghapus pesanan
    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $pesanan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dihapus'
        ], 200);
    }
}