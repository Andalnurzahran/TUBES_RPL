<?php

namespace App\Http\Controllers;

use App\Models\Botol;
use App\Models\Parfum;
use Illuminate\Http\Request;

class KasirProdukController extends Controller
{
    // Halaman "Produk": kasir mencari & memilih parfum (SCH-01, MP-1) untuk
    // ditambahkan ke keranjang, memakai "botol aktif" yang sudah dipilih
    // sebelumnya di halaman Botol.
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kategori = $request->query('kategori');

        $parfumList = Parfum::query()
            ->when($search, fn ($q) => $q->where('nama_parfum', 'like', "%{$search}%")
                ->orWhere('kategori_aroma', 'like', "%{$search}%"))
            ->when($kategori, fn ($q) => $q->where('kategori_aroma', $kategori))
            ->orderBy('nama_parfum')
            ->paginate(8)
            ->withQueryString();

        $kategoriList = Parfum::whereNotNull('kategori_aroma')
            ->where('kategori_aroma', '!=', '')
            ->distinct()
            ->orderBy('kategori_aroma')
            ->pluck('kategori_aroma');

        $botolAktif = Botol::find(session('botol_aktif_id'));

        return view('kasir.produk.index', compact('parfumList', 'search', 'kategori', 'kategoriList', 'botolAktif'));
    }
}
