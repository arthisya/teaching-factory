<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cipta extends Model
{
    protected $table = 'cipta';
    protected $primaryKey = 'cipta_id';

    protected $fillable = [
        'produk_id',
        'pencipta_id'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function pencipta()
    {
        return $this->belongsTo(Pencipta::class, 'pencipta_id');
    }
}
