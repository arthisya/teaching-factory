<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bukti extends Model
{
    protected $table = 'bukti';
    protected $primaryKey = 'bukti_id';

    protected $fillable = [
        'nama_dokumen',
        'dokumen',
        'produk_id'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
