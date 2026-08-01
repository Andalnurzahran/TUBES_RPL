<?php

namespace App\Http\Controllers;

use App\Models\Botol;
use App\Models\Keranjang;
use App\Models\Parfum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    // Halaman "Keranjang": ringkasan item yang sudah dipilih + checkout.
    public function index(Request $request)
    {
        $keranjang = Keranjang::with(['parfum', 'botol'])
            ->where('id_kasir', Auth::guard('kasir')->id())
            ->latest()
            ->get();

        $totalKeranjang = $keranjang->sum('subtotal');

        return view('kasir.keranjang.index', compact('keranjang', 'totalKeranjang'));
    }

    // Dipanggil dari halaman Produk: tambah satu parfum + jumlah ke keranjang.
    // Ukuran botol TIDAK dikirim dari form ini — diambil dari "botol aktif" yang
    // sudah dipilih kasir sebelumnya di halaman Botol (session), supaya satu baris
    // keranjang tetap punya pasangan parfum+botol sesuai skema database.
    public function store(Request $request)
    {
        $idBotolAktif = session('botol_aktif_id');

        if (! $idBotolAktif) {
            return back()->with('error', 'Pilih ukuran botol dulu di menu Botol sebelum menambahkan parfum.');
        }

        $data = $request->validate([
            'id_parfum' => ['required', 'exists:parfum,id_parfum'],
            'jumlah_barang' => ['required', 'integer', 'min:1'],
        ]);

        $parfum = Parfum::findOrFail($data['id_parfum']);
        $botol = Botol::find($idBotolAktif);

        if (! $botol) {
            session()->forget('botol_aktif_id');
            return back()->with('error', 'Botol aktif tidak ditemukan, silakan pilih ulang di menu Botol.');
        }

        $idKasir = Auth::guard('kasir')->id();

        if ($data['jumlah_barang'] > $parfum->stok_parfum) {
            return back()->with('error', "Stok {$parfum->nama_parfum} tidak mencukupi.");
        }
        if ($data['jumlah_barang'] > $botol->stok_botol) {
            return back()->with('error', "Stok botol {$botol->ukuran_botol} tidak mencukupi.");
        }

        $hargaSatuan = $parfum->harga + $botol->harga_botol;

        $existing = Keranjang::where('id_kasir', $idKasir)
            ->where('id_parfum', $parfum->id_parfum)
            ->where('id_botol', $botol->id_botol)
            ->first();

        if ($existing) {
            $jumlahBaru = $existing->jumlah_barang + $data['jumlah_barang'];
            $existing->update([
                'jumlah_barang' => $jumlahBaru,
                'subtotal' => $jumlahBaru * $hargaSatuan,
            ]);
        } else {
            Keranjang::create([
                'id_kasir' => $idKasir,
                'id_parfum' => $parfum->id_parfum,
                'id_botol' => $botol->id_botol,
                'jumlah_barang' => $data['jumlah_barang'],
                'subtotal' => $data['jumlah_barang'] * $hargaSatuan,
            ]);
        }

        return back()->with('status', "{$parfum->nama_parfum} ({$botol->ukuran_botol}) ditambahkan ke keranjang.");
    }

    public function destroy(Keranjang $keranjang)
    {
        abort_unless($keranjang->id_kasir === Auth::guard('kasir')->id(), 403);

        $keranjang->delete();

        return back()->with('status', 'Item dihapus dari keranjang.');
    }
}
