<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table      = 'user';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'username',
        'password',
        'level',
        'prod_id',
    ];

    protected $hidden = [
        'password',
    ];

    // Mutator: otomatis hash password
    public function setPasswordAttribute($value)
    {
        if ($value) {
            $this->attributes['password'] = bcrypt($value);
        }
    }

    // Relasi ke Program Studi
    public function prod()
    {
        return $this->belongsTo(Prod::class, 'prod_id');
    }

    // Contoh relasi lain
    public function formInquiries()
    {
        return $this->hasMany(FormInquiry::class, 'user_id');
    }
}
