<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pencipta extends Model
{
    protected $table = 'pencipta';
    protected $primaryKey = 'pencipta_id';

    protected $fillable = [
        'nama_pencipta',
        'role',
    ];

    public function cipta()
    {
        return $this->hasMany(Cipta::class, 'pencipta_id');
    }
}
