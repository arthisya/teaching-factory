<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buat extends Model
{
    protected $table = 'buat';
    protected $primaryKey = 'buat_id';

    protected $fillable = [
        'produk_id',
        'prod_id'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function prod()
    {
        return $this->belongsTo(Prod::class, 'prod_id');
    }
}
