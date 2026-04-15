<?php
namespace App\Http\Controllers;

use App\Models\Prod;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index()
    {
        $prods = Prod::orderBy('nama_prod')->get();
        return view('admin.prodi', compact('prods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_prod' => 'required|string|max:100',
        ]);

        Prod::create([
            'nama_prod' => $request->nama_prod,
        ]);

        return redirect()->route('prodi.index')
            ->with('success', 'Program Studi berhasil ditambahkan.');
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_prod' => 'required|string|max:100',
        ]);

        $prod = Prod::findOrFail($id);
        $prod->update(['nama_prod' => $request->nama_prod]);

        return redirect()->route('prodi.index')->with('success', 'Program Studi berhasil diupdate.');
    }

    public function destroy($id)
    {
        $prod = Prod::findOrFail($id);
        $prod->delete();

        return redirect()->route('prodi.index')->with('success', 'Program Studi berhasil dihapus.');
    }
}
