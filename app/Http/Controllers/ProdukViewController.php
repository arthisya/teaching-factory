<?php

namespace App\Http\Controllers;

use App\Models\Pencipta;
use App\Models\Prod;
use App\Models\Produk;

class ProdukViewController extends Controller
{
    public function index()
    {
        $produk = Produk::with(['gambar', 'cipta.pencipta', 'kerjasama.mitra', 'buat.prod'])->get();
        $prodi = Prod::all();
        $pencipta = Pencipta::all();

        return view('Page.product', compact('produk', 'prodi', 'pencipta'));
    }

    public function show($id)
    {
        $produk = Produk::with(['gambar', 'cipta.pencipta', 'kerjasama.mitra', 'buat.prod'])
            ->where('produk_id', $id)
            ->firstOrFail();
        $prodi = Prod::all();
        $pencipta = Pencipta::all();
        return view('Page.detail', compact('produk','prodi','pencipta'));
    }
}
