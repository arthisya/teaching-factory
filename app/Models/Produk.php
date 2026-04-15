<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'produk_id';

    protected $fillable = [
        'nama_produk',
        'kategori',
        'deskripsi',
        'rating_id',
        'status_ketersediaan',
        'tanggal_pembuatan',
        'harga',
        'prod_id',
        'nomor_kontak'
    ];
    public function penciptas()
    {
        return $this->belongsToMany(
            Pencipta::class,
            'cipta',      // tabel pivot
            'produk_id',  // FK di pivot ke produk
            'pencipta_id' // FK di pivot ke pencipta
        );
    }

    public function gambar()
    {
        return $this->hasMany(Gambar::class, 'produk_id');
    }

    public function bukti()
    {
        return $this->hasOne(Bukti::class, 'produk_id');
    }

    public function cipta()
    {
        return $this->hasMany(Cipta::class, 'produk_id');
    }

    public function kerjasama()
    {
        return $this->hasMany(Kerjasama::class, 'produk_id');
    }

    public function collab()
    {
        return $this->hasMany(Collab::class, 'produk_id');
    }

    public function buat()
    {
        return $this->hasOne(Buat::class, 'produk_id');
    }

    public function formInquiry()
    {
        return $this->hasMany(FormInquiry::class, 'produk_id');
    }
    public function prod()
    {
        return $this->belongsTo(Prod::class, 'prod_id', 'prod_id');
    }

}
