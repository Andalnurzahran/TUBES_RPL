<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class StrukController extends Controller
{
    public function show(Transaksi $transaksi)
    {
        abort_unless($transaksi->id_kasir === Auth::guard('kasir')->id(), 403);

        $transaksi->load(['detailTransaksi.parfum', 'detailTransaksi.botol', 'kasir', 'pelanggan', 'struk']);

        return view('kasir.struk.show', compact('transaksi'));
    }
}
