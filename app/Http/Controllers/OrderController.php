<?php

namespace App\Http\Controllers;

use App\Models\Botol;
use App\Models\Keranjang;
use App\Models\Parfum;
use App\Models\Pelanggan;
use App\Models\Struk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => ['nullable', 'string', 'max:100'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'metode_pembayaran' => ['required', 'in:tunai,debit,qris,kartu_kredit'],
        ]);

        $idKasir = Auth::guard('kasir')->id();
        $keranjangItems = Keranjang::with(['parfum', 'botol'])
            ->where('id_kasir', $idKasir)
            ->get();

        if ($keranjangItems->isEmpty()) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        try {
            $transaksi = DB::transaction(function () use ($keranjangItems, $data, $idKasir) {
                // Cek ulang stok sesaat sebelum checkout (menghindari race condition).
                foreach ($keranjangItems as $item) {
                    $parfum = Parfum::lockForUpdate()->findOrFail($item->id_parfum);
                    $botol = Botol::lockForUpdate()->findOrFail($item->id_botol);

                    if ($item->jumlah_barang > $parfum->stok_parfum || $item->jumlah_barang > $botol->stok_botol) {
                        throw new \RuntimeException("Stok {$parfum->nama_parfum} / botol {$botol->ukuran_botol} tidak lagi mencukupi.");
                    }
                }

                // Simpan / cari data pelanggan (DT-5) kalau nama diisi.
                // Dicocokkan berdasarkan nomor telepon supaya pelanggan yang sama
                // tidak dobel-dobel tercatat setiap kali belanja.
                $idPelanggan = null;
                if (! empty($data['nama_pelanggan'])) {
                    if (! empty($data['no_telepon'])) {
                        $pelanggan = Pelanggan::firstOrNew(['no_telepon' => $data['no_telepon']]);
                        $pelanggan->nama_pelanggan = $data['nama_pelanggan'];
                        $pelanggan->alamat = $data['alamat'] ?? $pelanggan->alamat;
                        $pelanggan->save();
                    } else {
                        $pelanggan = Pelanggan::create([
                            'nama_pelanggan' => $data['nama_pelanggan'],
                            'no_telepon' => null,
                            'alamat' => $data['alamat'] ?? null,
                        ]);
                    }
                    $idPelanggan = $pelanggan->id_pelanggan;
                }

                $total = $keranjangItems->sum('subtotal');

                $transaksi = Transaksi::create([
                    'tanggal_transaksi' => now(),
                    'id_kasir' => $idKasir,
                    'id_pelanggan' => $idPelanggan,
                    'total_harga' => $total,
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'status_transaksi' => 'selesai',
                ]);

                foreach ($keranjangItems as $item) {
                    DetailTransaksi::create([
                        'id_transaksi' => $transaksi->id_transaksi,
                        'id_parfum' => $item->id_parfum,
                        'id_botol' => $item->id_botol,
                        'jumlah' => $item->jumlah_barang,
                        'harga_satuan' => $item->parfum->harga + $item->botol->harga_botol,
                        'subtotal' => $item->subtotal,
                    ]);

                    $item->parfum->decrement('stok_parfum', $item->jumlah_barang);
                    $item->botol->decrement('stok_botol', $item->jumlah_barang);
                }

                Struk::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'tanggal_cetak' => now(),
                    'total_pembayaran' => $total,
                ]);

                Keranjang::where('id_kasir', $idKasir)->delete();

                return $transaksi;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('kasir.struk.show', $transaksi)
            ->with('status', 'Transaksi berhasil diproses.');
    }
}
