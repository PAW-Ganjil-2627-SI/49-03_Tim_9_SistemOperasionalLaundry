<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganApiController extends Controller
{
    // Menampilkan semua data pelanggan
    public function index()
    {
        $pelanggan = Pelanggan::all();

        return response()->json([
            'success' => true,
            'message' => 'Data pelanggan berhasil ditampilkan',
            'data' => $pelanggan
        ], 200);
    }

    // Menampilkan detail pelanggan berdasarkan ID
    public function show($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail pelanggan berhasil ditampilkan',
            'data' => $pelanggan
        ], 200);
    }

    // Menambahkan pelanggan
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:255',
            'catatan_khusus' => 'nullable|string'
        ]);

        $pelanggan = Pelanggan::create($request->only([
            'nama_pelanggan',
            'nomor_telepon',
            'catatan_khusus'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil ditambahkan',
            'data' => $pelanggan
        ], 201);
    }

    // Memperbarui data pelanggan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:255',
            'catatan_khusus' => 'nullable|string'
        ]);

        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->update($request->only([
            'nama_pelanggan',
            'nomor_telepon',
            'catatan_khusus'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil diperbarui',
            'data' => $pelanggan
        ], 200);
    }

    // Menghapus pelanggan
    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $pelanggan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil dihapus'
        ], 200);
    }
}
