<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';

    protected $fillable = ['username', 'password', 'nama_admin', 'role'];
    protected $hidden = ['password'];

    public function parfum()
    {
        return $this->hasMany(Parfum::class, 'id_admin');
    }

    public function botol()
    {
        return $this->hasMany(Botol::class, 'id_admin');
    }
}
