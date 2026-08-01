<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    protected $table = 'keranjang';
    protected $primaryKey = 'id_keranjang';

    protected $fillable = ['id_kasir', 'id_parfum', 'id_botol', 'jumlah_barang', 'subtotal'];

    public function kasir()
    {
        return $this->belongsTo(Kasir::class, 'id_kasir');
    }

    public function parfum()
    {
        return $this->belongsTo(Parfum::class, 'id_parfum');
    }

    public function botol()
    {
        return $this->belongsTo(Botol::class, 'id_botol');
    }
}
