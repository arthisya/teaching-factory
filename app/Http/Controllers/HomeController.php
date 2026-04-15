<?php
namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Prod;
use App\Models\Pencipta;

class HomeController extends Controller
{
    public function index()
    {
        $produk = Produk::with(['gambar', 'cipta.pencipta', 'kerjasama.mitra', 'buat.prod'])->get();
        $prodi = Prod::all();
        $pencipta = Pencipta::all();

        return view('Page/home', compact('produk', 'prodi', 'pencipta'));
    }
    public function show($id)
    {
        $produk = Produk::with(['gambar', 'cipta.pencipta', 'kerjasama.mitra'])
            ->where('produk_id', $id)
            ->firstOrFail();

        return view('Page/detail', compact('produk'));
    }

}
