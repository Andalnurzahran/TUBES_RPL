@extends('layouts.kasir')

@section('title', 'Keranjang - BRZYLE Perfume')
@section('page_title', 'Keranjang Belanja')

@section('content')
<div style="margin-bottom:24px;">
    <div style="font-size:24px; font-weight:600;">Keranjang Belanja</div>
    <div style="color:var(--text-muted); font-size:14px;">
        Terdapat {{ $keranjang->count() }} item dalam keranjang kamu.
    </div>
</div>

@if ($keranjang->isEmpty())
    <div class="card" style="padding:48px; text-align:center;">
        <div style="font-size:16px; font-weight:600; margin-bottom:8px;">Keranjang masih kosong</div>
        <div style="color:var(--text-muted); font-size:14px; margin-bottom:20px;">Cari parfum dan tambahkan ke keranjang untuk memulai transaksi.</div>
        <a href="{{ route('kasir.produk.index') }}" class="btn-primary" style="display:inline-block;">Pilih Parfum</a>
    </div>
@else
    <div style="display:grid; grid-template-columns: 2fr 1fr; gap:20px; align-items:start;">
        {{-- Kolom kiri: daftar item --}}
        <div style="display:flex; flex-direction:column; gap:16px;">
            @foreach ($keranjang as $item)
                <div class="card" style="padding:20px; display:flex; align-items:center; gap:16px;">
                    <div style="width:72px; height:72px; border-radius:8px; background:var(--pink-tint); flex-shrink:0; display:flex; align-items:center; justify-content:center;">
                        <span style="font-size:22px; font-weight:700; color:var(--maroon); opacity:0.6;">{{ strtoupper(substr($item->parfum->nama_parfum, 0, 1)) }}</span>
                    </div>
                    <div style="flex:1; min-width:0;">
                        <div style="font-size:16px; font-weight:600;">{{ $item->parfum->nama_parfum }}</div>
                        <div style="font-size:13px; color:var(--text-muted);">{{ $item->botol->ukuran_botol }} &middot; {{ $item->jumlah_barang }} pcs</div>
                    </div>
                    <div style="text-align:right; flex-shrink:0;">
                        <div style="font-size:16px; font-weight:700; color:var(--maroon);">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        <form method="POST" action="{{ route('kasir.keranjang.destroy', $item) }}"
                              onsubmit="return confirm('Hapus item ini?')" style="margin-top:4px;">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none; border:none; color:#b3261e; font-size:13px; cursor:pointer; padding:0;">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach

            <a href="{{ route('kasir.produk.index') }}" style="color:var(--maroon); font-weight:600; font-size:14px;">+ Tambah item lain</a>
        </div>

        {{-- Kolom kanan: ringkasan & checkout --}}
        <div class="card" style="padding:24px; position:sticky; top:96px;">
            <div style="font-size:20px; font-weight:600; margin-bottom:16px;">Ringkasan Pesanan</div>

            <div style="display:flex; justify-content:space-between; font-size:14px; color:var(--text-muted); margin-bottom:12px;">
                <span>Subtotal</span>
                <span style="font-weight:600; color:var(--text);">Rp {{ number_format($totalKeranjang, 0, ',', '.') }}</span>
            </div>
            <div style="border-top:1px solid var(--border); margin:12px 0;"></div>
            <div style="display:flex; justify-content:space-between; font-size:16px; font-weight:700; margin-bottom:20px;">
                <span>Total</span>
                <span style="color:var(--maroon);">Rp {{ number_format($totalKeranjang, 0, ',', '.') }}</span>
            </div>

            <form method="POST" action="{{ route('kasir.order.store') }}">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="display:block; font-size:12px; font-weight:600; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); margin-bottom:6px;">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Kosongkan untuk walk-in"
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px; font-size:14px;">
                    @error('nama_pelanggan') <div style="color:#b3261e; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div style="margin-bottom:14px;">
                    <label style="display:block; font-size:12px; font-weight:600; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); margin-bottom:6px;">No. Telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" placeholder="08xxxxxxxxxx"
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px; font-size:14px;">
                    @error('no_telepon') <div style="color:#b3261e; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>
                <div style="margin-bottom:20px;">
                    <label style="display:block; font-size:12px; font-weight:600; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); margin-bottom:6px;">Alamat</label>
                    <textarea name="alamat" rows="2" placeholder="Opsional"
                        style="width:100%; padding:10px; border:1px solid var(--border); border-radius:8px; font-size:14px; resize:vertical; font-family:inherit;">{{ old('alamat') }}</textarea>
                    @error('alamat') <div style="color:#b3261e; font-size:12px; margin-top:4px;">{{ $message }}</div> @enderror
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block; font-size:12px; font-weight:600; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); margin-bottom:8px;">Metode Pembayaran</label>
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:8px;">
                        @foreach (['tunai' => 'Tunai', 'debit' => 'Debit', 'qris' => 'QRIS', 'kartu_kredit' => 'Kartu Kredit'] as $val => $label)
                            <label style="border:1px solid var(--border); border-radius:8px; padding:12px; text-align:center; font-size:13px; font-weight:600; cursor:pointer; display:block;">
                                <input type="radio" name="metode_pembayaran" value="{{ $val }}" {{ $loop->first ? 'checked' : '' }} style="margin-right:6px;">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn-primary" style="width:100%; padding:14px;">
                    Proses Order & Cetak Struk
                </button>
            </form>
        </div>
    </div>
@endif
@endsection
