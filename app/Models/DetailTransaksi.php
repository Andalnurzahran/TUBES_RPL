<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail_transaksi';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_transaksi', 'id_parfum', 'id_botol',
        'jumlah', 'harga_satuan', 'subtotal',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi');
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
