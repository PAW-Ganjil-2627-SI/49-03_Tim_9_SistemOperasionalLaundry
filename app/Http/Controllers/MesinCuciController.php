<?php

namespace App\Http\Controllers;

use App\Models\MesinCuci;
use Illuminate\Http\Request;

class MesinCuciController extends Controller
{
    // Menampilkan daftar mesin cuci
    public function index()
    {
        $mesincuci = MesinCuci::all();

        return view('daftar-mesin', compact('mesincuci'));
    }

    public function create()
    {
        return view('form-mesin');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nama_mc001'   => 'required|string|max:100',
        'kapasitas_kg' => 'required|numeric|min:1',
    ]);

    MesinCuci::create($validated);

    return redirect()
        ->route('mesincuci.index')
        ->with('success', 'Data mesin cuci berhasil ditambahkan.');
}

    public function edit($id)
    {
        $mesin = MesinCuci::findOrFail($id);

        return view('form-mesin', compact('mesin'));
    }


    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'nama_mc001'   => 'required|string|max:100',
        'kapasitas_kg' => 'required|numeric|min:1',
    ]);

    $mesin = MesinCuci::findOrFail($id);
    $mesin->update($validated);

    return redirect()
        ->route('mesincuci.index')
        ->with('success', 'Data mesin cuci berhasil diperbarui.');
}

    // Menghapus data mesin
    public function destroy($id)
    {
        $mesin = MesinCuci::findOrFail($id);

        $mesin->delete();

        return redirect()
            ->route('mesincuci.index')
            ->with('success', 'Data mesin cuci berhasil dihapus.');
    }
}
