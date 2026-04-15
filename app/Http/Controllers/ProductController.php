<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Gambar;
use App\Models\Pencipta;
use App\Models\Cipta;
use App\Models\Kerjasama;
use App\Models\Mitra;
use App\Models\Prod;
use App\Models\Matkul;
use App\Models\Collab;
use App\Models\Bukti;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Tampilkan semua produk + mitra
    public function index()
    {
        $user = auth()->user(); // ambil user login

        $produk = Produk::with(['gambar', 'cipta.pencipta', 'kerjasama.mitra', 'buat.prod', 'collab.matkul'])
            ->when($user->level != 3, function ($query) use ($user) {
                // jika level bukan admin (3), filter prodi sesuai user
                $query->where('prod_id', $user->prod_id);
            })
            ->get();

        $mitra = Mitra::all();
        $matkul = Matkul::all();
        $pencipta = Pencipta::all();

        // Jika admin → semua prodi
        // Jika bukan admin → hanya prodi miliknya
        $prodi = ($user->level == 3)
            ? Prod::all()
            : Prod::where('prod_id', $user->prod_id)->get();

        return view('Admin.index', compact('produk', 'mitra', 'prodi', 'matkul', 'pencipta'));
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'status_ketersediaan' => 'required|in:Tersedia,Tidak Tersedia',
            'tanggal_pembuatan' => 'required|date',
            'harga' => 'required|numeric',
            'gambar.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pencipta' => 'nullable|array',
            'mitra' => 'nullable|array',
            'prod_id' => 'required|integer',
            'matkul' => 'nullable|array',
            'bukti' => 'nullable|mimes:pdf|max:5120',
            'nomor_kontak' => 'required|string|max:20',

        ]);

        // Buat produk
        $produk = Produk::create($data);

        // Upload gambar ke storage/public
        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $img) {
                $path = $img->store('produk', 'public'); // otomatis di storage/app/public/produk
                Gambar::create([
                    'produk_id' => $produk->produk_id,
                    'gambar' => $path
                ]);
            }
        }

        // Simpan relasi pencipta
        if (!empty($request->pencipta)) {
            foreach ($request->pencipta as $p) {
                Cipta::create([
                    'produk_id' => $produk->produk_id,
                    'pencipta_id' => $p
                ]);
            }
        }

        // Simpan relasi mitra
        if (!empty($request->mitra)) {
            foreach ($request->mitra as $m) {
                Kerjasama::create([
                    'produk_id' => $produk->produk_id,
                    'mitra_id' => $m
                ]);
            }
        }
        if (!empty($request->matkul)) {
            foreach ($request->matkul as $mt) {
                Collab::create([
                    'produk_id' => $produk->produk_id,
                    'matkul_id' => $mt
                ]);
            }
        }

        // Upload bukti PDF
        if ($request->hasFile('bukti')) {

            $file = $request->file('bukti');
            $path = $file->store('bukti', 'public');  // simpan ke storage/app/public/bukti

            Bukti::create([
                'produk_id' => $produk->produk_id,
                'nama_dokumen' => $file->getClientOriginalName(),
                'dokumen' => $path
            ]);
        }



        return redirect()->back()->with('success', 'Produk berhasil ditambahkan.');
    }

    // Update produk
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'status_ketersediaan' => 'required|in:Tersedia,Tidak Tersedia',
            'tanggal_pembuatan' => 'required|date',
            'harga' => 'required|numeric',
            'gambar.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pencipta' => 'nullable|array',
            'mitra' => 'nullable|array',
            'matkul' => 'nullable|array',
            'prod_id' => 'required|integer',
            'nomor_kontak' => 'required|string|max:20',

        ]);

        $produk->update($data);
        if ($request->hasFile('gambar')) {

            // hapus file fisik
            foreach ($produk->gambar as $img) {
                if (Storage::disk('public')->exists($img->gambar)) {
                    Storage::disk('public')->delete($img->gambar);
                }
                $img->delete(); // hapus row dari DB
            }

            // upload gambar baru
            foreach ($request->file('gambar') as $img) {
                $path = $img->store('produk', 'public');
                $produk->gambar()->create(['gambar' => $path]);
            }
        }
        // Sync pencipta
        // Hapus semua pencipta sebelumnya
        $produk->cipta()->delete();

        // Tambahkan pencipta baru
        if (!empty($request->pencipta)) {
            foreach ($request->pencipta as $p) {
                Cipta::create([
                    'produk_id' => $produk->produk_id,
                    'pencipta_id' => $p
                ]);
            }
        }




        // Sync mitra
        $produk->kerjasama()->delete();
        if (!empty($request->mitra)) {
            foreach ($request->mitra as $m) {
                Kerjasama::create([
                    'produk_id' => $produk->produk_id,
                    'mitra_id' => $m
                ]);
            }
        }
        $produk->collab()->delete();
        if (!empty($request->matkul)) {
            foreach ($request->matkul as $mt) {
                Collab::create([
                    'produk_id' => $produk->produk_id,
                    'matkul_id' => $mt
                ]);
            }
        }
        // Update bukti PDF
        if ($request->hasFile('bukti')) {

            // hapus bukti lama
            if ($produk->bukti) {
                if (Storage::disk('public')->exists($produk->bukti->dokumen)) {
                    Storage::disk('public')->delete($produk->bukti->dokumen);
                }
                $produk->bukti()->delete();
            }

            // upload baru
            $file = $request->file('bukti');
            $path = $file->store('bukti', 'public');

            Bukti::create([
                'produk_id' => $produk->produk_id,
                'nama_dokumen' => $file->getClientOriginalName(),
                'dokumen' => $path
            ]);
        }


        return redirect()->back()->with('success', 'Produk berhasil diperbarui.');
    }

    // Hapus produk
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        // Hapus gambar fisik & DB
        foreach ($produk->gambar as $img) {
            if (Storage::disk('public')->exists($img->gambar)) {
                Storage::disk('public')->delete($img->gambar);
            }
            $img->delete();
        }

        // Hapus relasi pencipta & mitra
        $produk->cipta()->delete();
        $produk->kerjasama()->delete();
        $produk->collab()->delete();
        $produk->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus.');
    }
}
