<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collab extends Model
{
    protected $table = 'collab';
    protected $primaryKey = 'collab_id';

    protected $fillable = [
        'produk_id',
        'matkul_id',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function matkul()
    {
        return $this->belongsTo(Matkul::class, 'matkul_id');
    }
}
