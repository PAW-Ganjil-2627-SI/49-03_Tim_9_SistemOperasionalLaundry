<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function menu() {
        return view('menu');
    }

    public function index() {
       
        $pelanggans = Pelanggan::orderBy('id_pelanggan', 'ASC')->get();
        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create() {
        return view('pelanggan.create');
    }

    public function store(Request $request) {
        
        if (empty($request->id_pelanggan) || empty($request->nama_pelanggan) || empty($request->nomor_telepon)) {
            return redirect()->back()->with('error', 'ID Pelanggan, Nama, dan Nomor Telepon wajib diisi.');
        }

        Pelanggan::create([
            'id_pelanggan' => $request->id_pelanggan,
            'nama_pelanggan' => $request->nama_pelanggan,
            'nomor_telepon' => $request->nomor_telepon,
            'catatan_khusus' => $request->catatan_khusus,
        ]);

        
        return redirect()->route('pelanggan.index')->with('success_alert', 'Data berhasil ditambahkan!');
    }

    public function edit($id) {
        
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request) {
        $pelanggan = Pelanggan::findOrFail($request->id_pelanggan);
        
        
        $pelanggan->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'nomor_telepon' => $request->nomor_telepon,
            'catatan_khusus' => $request->catatan_khusus,
        ]);

        
        return redirect()->route('pelanggan.index')->with('success_alert', 'Data berhasil diubah!');
    }

    public function destroy($id) {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        
        return redirect()->route('pelanggan.index')->with('success_alert', 'Data berhasil dihapus!');
    }
}
