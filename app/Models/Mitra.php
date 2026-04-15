<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    protected $table = 'mitra';
    protected $primaryKey = 'mitra_id';

    protected $fillable = [
        'nama_mitra',
        'nomor_kontakemail',
        'status_kerjasama',
        'kontribusi_peran',
    ];

    public function kerjasama()
    {
        return $this->hasMany(Kerjasama::class, 'mitra_id');
    }
}
