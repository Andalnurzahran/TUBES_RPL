<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KasirTransaksiController extends Controller
{
    // Halaman "Transaksi": riwayat transaksi milik kasir yang sedang login (RWT-1).
    public function index(Request $request)
    {
        $search = $request->query('search');
        $idKasir = Auth::guard('kasir')->id();

        $transaksi = Transaksi::with(['pelanggan', 'detailTransaksi.parfum'])
            ->where('id_kasir', $idKasir)
            ->when($search, function ($q) use ($search) {
                $q->whereHas('pelanggan', fn ($qq) => $qq->where('nama_pelanggan', 'like', "%{$search}%"))
                  ->orWhereHas('detailTransaksi.parfum', fn ($qq) => $qq->where('nama_parfum', 'like', "%{$search}%"));
            })
            ->orderByDesc('tanggal_transaksi')
            ->paginate(8)
            ->withQueryString();

        return view('kasir.transaksi.index', compact('transaksi', 'search'));
    }
}
