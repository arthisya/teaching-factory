<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matkul extends Model
{
    protected $table = 'matkul';
    protected $primaryKey = 'matkul_id';

    protected $fillable = [
        'nama_matkul',
    ];

    public function collab()
    {
        return $this->hasMany(Collab::class, 'matkul_id');
    }
}
