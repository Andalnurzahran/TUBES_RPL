<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Struk extends Model
{
    protected $table = 'struk';
    protected $primaryKey = 'id_struk';

    protected $fillable = ['id_transaksi', 'tanggal_cetak', 'total_pembayaran'];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi');
    }
}
