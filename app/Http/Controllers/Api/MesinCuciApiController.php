<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MesinCuci;
use Illuminate\Http\Request;

class MesinCuciApiController extends Controller
{
    // Menampilkan semua data mesin cuci
    public function index()
    {
        $mesin = MesinCuci::all();

        return response()->json([
            'success' => true,
            'message' => 'Data mesin cuci berhasil ditampilkan',
            'data' => $mesin
        ], 200);
    }

    // Menampilkan detail mesin cuci
    public function show($id)
    {
        $mesin = MesinCuci::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail mesin cuci berhasil ditampilkan',
            'data' => $mesin
        ], 200);
    }

    // Menambahkan mesin cuci
    public function store(Request $request)
    {
        $request->validate([
            'nama_mc001' => 'required|string|max:100',
            'jenis' => 'sometimes|required|string|max:20',
            'merek' => 'nullable|string|max:100',
            'kapasitas_kg' => 'required|integer|min:1',
            'status_operasional' => 'sometimes|required|in:Aktif,Maintenance'
        ]);

        $mesin = MesinCuci::create($request->only([
            'nama_mc001',
            'jenis',
            'merek',
            'kapasitas_kg',
            'status_operasional'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Mesin cuci berhasil ditambahkan',
            'data' => $mesin
        ], 201);
    }

    // Memperbarui mesin cuci
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_mc001' => 'required|string|max:100',
            'jenis' => 'sometimes|required|string|max:20',
            'merek' => 'nullable|string|max:100',
            'kapasitas_kg' => 'required|integer|min:1',
            'status_operasional' => 'sometimes|required|in:Aktif,Maintenance'
        ]);

        $mesin = MesinCuci::findOrFail($id);

        $mesin->update($request->only([
            'nama_mc001',
            'jenis',
            'merek',
            'kapasitas_kg',
            'status_operasional'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Mesin cuci berhasil diperbarui',
            'data' => $mesin
        ], 200);
    }

    // Menghapus mesin cuci
    public function destroy($id)
    {
        $mesin = MesinCuci::findOrFail($id);

        $mesin->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mesin cuci berhasil dihapus'
        ], 200);
    }
}
