@extends('layouts.kasir')

@section('title', 'Produk - BRZYLE Perfume')
@section('page_title', 'Produk Parfum')
@section('search_placeholder', 'Cari parfum favorit...')

@section('content')
<div style="margin-bottom:24px;">
    <div style="font-size:24px; font-weight:600;">Koleksi Parfum</div>
    <div style="color:var(--text-muted); font-size:14px;">Pilih parfum dan jumlah untuk ditambahkan ke keranjang.</div>
</div>

@if ($botolAktif)
    <div style="background:var(--pink-tint); border-radius:8px; padding:12px 16px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; font-size:14px;">
        <span>Ukuran botol aktif: <strong>{{ $botolAktif->ukuran_botol }}</strong> (+Rp {{ number_format($botolAktif->harga_botol, 0, ',', '.') }})</span>
        <a href="{{ route('kasir.botol.index') }}" style="color:var(--maroon); font-weight:600;">Ganti botol</a>
    </div>
@else
    <div style="background:#FFFBEB; border:1px solid #FDE68A; border-radius:8px; padding:12px 16px; margin-bottom:20px; font-size:14px; color:#B45309;">
        Kamu belum memilih ukuran botol. <a href="{{ route('kasir.botol.index') }}" style="font-weight:700; color:#B45309;">Pilih di menu Botol dulu &rarr;</a>
    </div>
@endif

@if ($kategoriList->isNotEmpty())
<div style="display:flex; gap:8px; margin-bottom:24px; flex-wrap:wrap;">
    <a href="{{ route('kasir.produk.index', ['search' => $search]) }}"
       style="padding:8px 20px; border-radius:9999px; font-size:13px; font-weight:600;
              background:{{ !$kategori ? 'var(--maroon)' : '#fff' }};
              color:{{ !$kategori ? '#fff' : 'var(--text-muted)' }};
              border:1px solid {{ !$kategori ? 'var(--maroon)' : 'var(--border)' }};">
        Semua
    </a>
    @foreach ($kategoriList as $k)
        <a href="{{ route('kasir.produk.index', ['search' => $search, 'kategori' => $k]) }}"
           style="padding:8px 20px; border-radius:9999px; font-size:13px; font-weight:600;
                  background:{{ $kategori === $k ? 'var(--maroon)' : '#fff' }};
                  color:{{ $kategori === $k ? '#fff' : 'var(--text-muted)' }};
                  border:1px solid {{ $kategori === $k ? 'var(--maroon)' : 'var(--border)' }};">
            {{ $k }}
        </a>
    @endforeach
</div>
@endif

<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:20px;">
    @forelse ($parfumList as $p)
        <div class="card" style="overflow:hidden;">
            <div style="height:140px; background:linear-gradient(135deg, var(--pink-tint), var(--pink-light)); display:flex; align-items:center; justify-content:center;">
                <span style="font-size:40px; font-weight:700; color:var(--maroon); opacity:0.5;">{{ strtoupper(substr($p->nama_parfum, 0, 1)) }} </div>
            <div style="padding:16px;">
                <div style="font-size:11px; font-weight:700; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); margin-bottom:4px;">
                    {{ $p->kategori_aroma ?? 'Parfum' }}
                </div>
                <div style="font-size:15px; font-weight:600; margin-bottom:4px;">{{ $p->nama_parfum }}</div>
                <div style="font-size:12px; color:var(--text-muted); margin-bottom:8px;">Stok: {{ $p->stok_parfum }}</div>
                <div style="font-size:17px; font-weight:700; color:var(--maroon); margin-bottom:12px;">
                    Rp {{ number_format($p->harga, 0, ',', '.') }}
                </div>

                @if ($p->stok_parfum > 0 && $botolAktif)
                    <form method="POST" action="{{ route('kasir.keranjang.store') }}" style="display:flex; gap:8px;">
                        @csrf
                        <input type="hidden" name="id_parfum" value="{{ $p->id_parfum }}">
                        <input type="number" name="jumlah_barang" value="1" min="1" max="{{ $p->stok_parfum }}" required
                            style="width:64px; padding:10px; border:1px solid var(--border); border-radius:8px; font-size:13px;">
                        <button type="submit" class="btn-primary" style="flex:1;">+ Tambah ke Keranjang</button>
                    </form>
                @elseif (! $botolAktif)
                    <button disabled style="width:100%; padding:10px; background:#E7E8E9; color:var(--text-muted); border:none; border-radius:8px; font-weight:600; font-size:13px;">
                        Pilih botol dulu
                    </button>
                @else
                    <button disabled style="width:100%; padding:10px; background:#E7E8E9; color:var(--text-muted); border:none; border-radius:8px; font-weight:600; font-size:14px;">
                        Stok Habis
                    </button>
                @endif
            </div>
        </div>
    @empty
        <p style="grid-column: 1 / -1; color:var(--text-muted); text-align:center; padding:40px 0;">Tidak ada parfum ditemukan.</p>
    @endforelse
</div>

<div style="margin-top:24px;">{{ $parfumList->links() }}</div>
@endsection
