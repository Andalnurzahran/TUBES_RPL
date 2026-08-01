<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Kasir extends Authenticatable
{
    protected $table = 'kasir';
    protected $primaryKey = 'id_kasir';

    protected $fillable = ['username', 'password', 'nama_kasir', 'no_telepon'];
    protected $hidden = ['password'];

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class, 'id_kasir');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_kasir');
    }
}
