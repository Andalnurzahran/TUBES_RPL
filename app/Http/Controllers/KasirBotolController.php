<?php

namespace App\Http\Controllers;

use App\Models\Botol;
use Illuminate\Http\Request;

class KasirBotolController extends Controller
{
    // Halaman "Botol": kasir mencari ukuran botol (SCH-2, UB-1) dan memilih
    // satu sebagai "botol aktif" untuk pasangan item yang akan ditambahkan
    // ke keranjang lewat halaman Produk.
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status'); // tersedia | habis | null (semua)

        $botolList = Botol::query()
            ->when($search, fn ($q) => $q->where('ukuran_botol', 'like', "%{$search}%"))
            ->when($status === 'tersedia', fn ($q) => $q->where('stok_botol', '>', 0))
            ->when($status === 'habis', fn ($q) => $q->where('stok_botol', '<=', 0))
            ->orderBy('ukuran_botol')
            ->paginate(8)
            ->withQueryString();

        $botolAktifId = session('botol_aktif_id');

        return view('kasir.botol.index', compact('botolList', 'search', 'status', 'botolAktifId'));
    }

    // Menetapkan botol yang dipilih sebagai "botol aktif" di session kasir.
    public function pilih(Botol $botol)
    {
        if ($botol->stok_botol <= 0) {
            return back()->with('error', "Botol {$botol->ukuran_botol} sedang habis.");
        }

        session(['botol_aktif_id' => $botol->id_botol]);

        return redirect()->route('kasir.produk.index')
            ->with('status', "Ukuran botol {$botol->ukuran_botol} dipilih. Sekarang pilih parfum & jumlahnya.");
    }
}
