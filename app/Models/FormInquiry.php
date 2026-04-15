<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormInquiry extends Model
{
    protected $table = 'form_inquiry';
    protected $primaryKey = 'form_id';

    protected $fillable = [
        'produk_id',
        'user_id',
        'prod_id',
        'inquiry_deskripsi',
        'tanggal'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function prod()
    {
        return $this->belongsTo(Prod::class, 'prod_id');
    }
}
