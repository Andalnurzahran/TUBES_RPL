@extends('layouts.kasir')

@section('title', 'Beranda - BRZYLE Perfume')
@section('page_title', 'BRZYLE Perfume')

@section('content')
@php
    $idKasir = auth('kasir')->id();
    $transaksiHariIni = \App\Models\Transaksi::where('id_kasir', $idKasir)->whereDate('tanggal_transaksi', today())->count();
    $omsetHariIni = \App\Models\Transaksi::where('id_kasir', $idKasir)->whereDate('tanggal_transaksi', today())->sum('total_harga');
@endphp

<div style="margin-bottom:4px; font-size:24px; font-weight:600;">Selamat datang, {{ auth('kasir')->user()->nama_kasir }}</div>
<div style="color:var(--text-muted); font-size:14px; margin-bottom:32px;">Berikut ringkasan aktivitas tokomu hari ini.</div>

<div style="background:var(--pink-light); border-radius:12px; padding:40px; margin-bottom:32px;">
    <div style="font-size:12px; font-weight:700; letter-spacing:1px; color:var(--pink); text-transform:uppercase; margin-bottom:8px;">Mulai Transaksi</div>
    <div style="font-size:32px; font-weight:700; color:var(--maroon-dark); margin-bottom:8px; max-width:500px;">Layani pelanggan dengan cepat dan akurat.</div>
    <div style="font-size:14px; color:#7C2848; max-width:400px; margin-bottom:20px;">Pilih parfum dan ukuran botol, lalu proses transaksi hanya dalam beberapa klik.</div>
    <a href="{{ route('kasir.produk.index') }}" class="btn-primary" style="display:inline-block;">Pilih Parfum &rarr;</a>
</div>

<div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:16px; margin-bottom:32px;">
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Transaksi Hari Ini</div>
        <div style="font-size:24px; font-weight:700; color:var(--maroon);">{{ $transaksiHariIni }}</div>
    </div>
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Omset Hari Ini</div>
        <div style="font-size:24px; font-weight:700; color:var(--maroon);">Rp {{ number_format($omsetHariIni, 0, ',', '.') }}</div>
    </div>
    <div class="card" style="padding:20px;">
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:6px;">Item di Keranjang</div>
        <div style="font-size:24px; font-weight:700; color:var(--maroon);">{{ $cartCount }}</div>
    </div>
</div>

<div style="font-size:20px; font-weight:600; margin-bottom:16px;">Menu Cepat</div>
<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px;">
    <a href="{{ route('kasir.produk.index') }}" class="card" style="padding:24px; display:flex; flex-direction:column; gap:8px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9A3F5F" stroke-width="2"><path d="M20 7H4a1 1 0 00-1 1v11a2 2 0 002 2h14a2 2 0 002-2V8a1 1 0 00-1-1z"/><path d="M16 7V5a4 4 0 00-8 0v2"/></svg>
        <div style="font-weight:600;">Produk Parfum</div>
        <div style="font-size:13px; color:var(--text-muted);">Cari & pilih parfum</div>
    </a>
    <a href="{{ route('kasir.botol.index') }}" class="card" style="padding:24px; display:flex; flex-direction:column; gap:8px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9A3F5F" stroke-width="2"><path d="M10 2h4M9 22h6a1 1 0 001-1v-8.34a4 4 0 00-1-2.64L14 8V4h1V2H9v2h1v4l-1 2.02a4 4 0 00-1 2.64V21a1 1 0 001 1z"/></svg>
        <div style="font-weight:600;">Ukuran Botol</div>
        <div style="font-size:13px; color:var(--text-muted);">Cek stok botol</div>
    </a>
    <a href="{{ route('kasir.keranjang.index') }}" class="card" style="padding:24px; display:flex; flex-direction:column; gap:8px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9A3F5F" stroke-width="2"><path d="M6 2l1.5 5M6 2H2M6 2l1.5 5m0 0L9 12h9l3-7H7.5zM9 12l-1 5h11M9 17a2 2 0 100 4 2 2 0 000-4zm10 0a2 2 0 100 4 2 2 0 000-4z"/></svg>
        <div style="font-weight:600;">Keranjang</div>
        <div style="font-size:13px; color:var(--text-muted);">Checkout pesanan</div>
    </a>
    <a href="{{ route('kasir.transaksi.index') }}" class="card" style="padding:24px; display:flex; flex-direction:column; gap:8px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#9A3F5F" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/><path d="M9 15h6M9 11h6M9 19h3"/></svg>
        <div style="font-weight:600;">Riwayat Transaksi</div>
        <div style="font-size:13px; color:var(--text-muted);">Lihat transaksi lalu</div>
    </a>
</div>
@endsection
