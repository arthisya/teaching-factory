<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    public function index()
    {
        $mitras = Mitra::orderBy('nama_mitra')->get();
        return view('Admin.mitra', compact('mitras'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mitra' => 'required|string|max:100',
            'nomor_kontakemail' => 'required|string|max:120',
            'status_kerjasama' => 'nullable|string|max:100',
            'kontribusi_peran' => 'nullable|string|max:255',
        ]);

        Mitra::create([
            'nama_mitra' => $request->nama_mitra,
            'nomor_kontakemail' => $request->nomor_kontakemail,
            'status_kerjasama' => $request->status_kerjasama,
            'kontribusi_peran' => $request->kontribusi_peran,
        ]);

        return redirect()->route('mitra.index')->with('success', 'Data Mitra berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_mitra' => 'required|string|max:100',
            'nomor_kontakemail' => 'required|string|max:120',
            'status_kerjasama' => 'nullable|string|max:100',
            'kontribusi_peran' => 'nullable|string|max:255',
        ]);

        $mitra = Mitra::findOrFail($id);

        $mitra->update([
            'nama_mitra' => $request->nama_mitra,
            'nomor_kontakemail' => $request->nomor_kontakemail,
            'status_kerjasama' => $request->status_kerjasama,
            'kontribusi_peran' => $request->kontribusi_peran,
        ]);

        return redirect()->route('mitra.index')->with('success', 'Data Mitra berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mitra = Mitra::findOrFail($id);
        $mitra->delete();

        return redirect()->route('mitra.index')->with('success', 'Data Mitra berhasil dihapus.');
    }
}
