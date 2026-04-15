<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prod extends Model
{
    protected $table = 'prod';
    protected $primaryKey = 'prod_id';

    protected $fillable = [
        'nama_prod',
    ];

    // Relasi ke User
    public function users()
    {
        return $this->hasMany(User::class, 'prod_id');
    }

    // Relasi ke Buat
    public function buat()
    {
        return $this->hasMany(Buat::class, 'prod_id');
    }

    // Relasi ke FormInquiry
    public function formInquiry()
    {
        return $this->hasMany(FormInquiry::class, 'prod_id');
    }
}
