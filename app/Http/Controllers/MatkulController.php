<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use App\Models\Produk;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    public function index()
    {
        // Ambil semua matkul beserta produk terkait
        $matkuls = Matkul::orderBy('nama_matkul')->get();
        return view('Admin.matkul', compact('matkuls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_matkul' => 'required|string|max:100',
            
        ]);

        Matkul::create([
            'nama_matkul' => $request->nama_matkul,
           
        ]);

        return redirect()->route('matkul.index')->with('success', 'Matkul berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_matkul' => 'required|string|max:100',
           
        ]);

        $matkul = Matkul::findOrFail($id);

        $matkul->update([
            'nama_matkul' => $request->nama_matkul,
           
        ]);
        return redirect()->route('matkul.index')->with('success', 'Matkul berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $matkul = Matkul::findOrFail($id);

        $matkul->delete();

        return redirect()->route('matkul.index')->with('success', 'Matkul berhasil dihapus.');
    }
}
