<?php


namespace App\Http\Controllers;

use App\Models\Pencipta;
use Illuminate\Http\Request;

class PenciptaController extends Controller
{
     public function index()
    {
        // Ambil semua matkul beserta produk terkait
        $penciptas = Pencipta::orderBy('nama_pencipta')->get();
        return view('Admin.pencipta', compact('penciptas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pencipta' => 'required|string|max:100',
            'role'    => 'required|string|max:100',
        ]);

        Pencipta::create([
            'nama_pencipta' => $request->nama_pencipta,
            'role'    => $request->role,
        ]);

        return redirect()->route('pencipta.index')->with('success', 'Pencipta berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pencipta' => 'required|string|max:100',
            'role'          => 'required|string|max:100',
        ]);

        $pencipta = Pencipta::findOrFail($id);

        $pencipta->update([
            'nama_pencipta' => $request->nama_pencipta,
            'role'          => $request->role,
        ]);
        return redirect()->route('pencipta.index')->with('success', 'Pencipta berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pencipta = Pencipta::findOrFail($id);

        $pencipta->delete();

        return redirect()->route('pencipta.index')->with('success', 'Pencipta berhasil dihapus.');
    }
}
