@extends('layouts.kasir')

@section('title', 'Botol - BRZYLE Perfume')
@section('page_title', 'Ukuran Botol')
@section('search_placeholder', 'Cari ukuran botol...')

@section('content')
<div style="margin-bottom:24px;">
    <div style="font-size:24px; font-weight:600;">Koleksi Botol</div>
    <div style="color:var(--text-muted); font-size:14px;">Pilih ukuran botol yang dipakai untuk item yang akan ditambahkan ke keranjang.</div>
</div>

<div style="display:flex; gap:8px; margin-bottom:24px; flex-wrap:wrap;">
    @foreach ([null => 'Semua', 'tersedia' => 'Tersedia', 'habis' => 'Habis'] as $val => $label)
        <a href="{{ route('kasir.botol.index', array_filter(['search' => $search, 'status' => $val])) }}"
           style="padding:8px 20px; border-radius:9999px; font-size:13px; font-weight:600;
                  background:{{ $status === $val ? 'var(--maroon)' : '#fff' }};
                  color:{{ $status === $val ? '#fff' : 'var(--text-muted)' }};
                  border:1px solid {{ $status === $val ? 'var(--maroon)' : 'var(--border)' }};">
            {{ $label }}
        </a>
    @endforeach
</div>

<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:20px;">
    @forelse ($botolList as $b)
        @php $aktif = $botolAktifId === $b->id_botol; @endphp
        <div class="card" style="overflow:hidden; {{ $aktif ? 'outline: 2px solid var(--maroon);' : '' }}">
            <div style="height:140px; background:linear-gradient(135deg, #F3F4F5, #E1E3E4); display:flex; align-items:center; justify-content:center; position:relative;">
                <span style="font-size:32px; font-weight:700; color:var(--text-muted); opacity:0.5;">{{ $b->ukuran_botol }}</span>
                @if ($aktif)
                    <span style="position:absolute; top:10px; right:10px; background:var(--maroon); color:#fff; font-size:10px; font-weight:700; padding:4px 10px; border-radius:9999px;">AKTIF</span>
                @endif
            </div>
            <div style="padding:16px;">
                <div style="font-size:16px; font-weight:600; margin-bottom:4px;">Botol {{ $b->ukuran_botol }}</div>
                <div style="font-size:12px; color:var(--text-muted); margin-bottom:10px;">
                    @if ($b->stok_botol > 0)
                        Stok tersedia: {{ $b->stok_botol }}
                    @else
                        <span style="color:#b3261e;">Stok habis</span>
                    @endif
                </div>
                <div style="font-size:17px; font-weight:700; color:var(--maroon); margin-bottom:12px;">
                    +Rp {{ number_format($b->harga_botol, 0, ',', '.') }}
                </div>

                @if ($b->stok_botol > 0)
                    <form method="POST" action="{{ route('kasir.botol.pilih', $b) }}">
                        @csrf
                        <button type="submit" class="{{ $aktif ? 'btn-outline' : 'btn-primary' }}" style="width:100%;">
                            {{ $aktif ? 'Sedang Dipakai' : '+ Tambah ke Keranjang' }}
                        </button>
                    </form>
                @else
                    <button disabled style="width:100%; padding:10px; background:#E7E8E9; color:var(--text-muted); border:none; border-radius:8px; font-weight:600; font-size:14px;">
                        Stok Habis
                    </button>
                @endif
            </div>
        </div>
    @empty
        <p style="grid-column: 1 / -1; color:var(--text-muted); text-align:center; padding:40px 0;">Tidak ada botol ditemukan.</p>
    @endforelse
</div>

<div style="margin-top:24px;">{{ $botolList->links() }}</div>

<a href="{{ route('kasir.produk.index') }}" class="btn-primary" style="display:inline-block; margin-top:24px;">Lanjut Pilih Parfum &rarr;</a>
@endsection
