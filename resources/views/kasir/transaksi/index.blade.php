@extends('layouts.kasir')

@section('title', 'Transaksi - BRZYLE Perfume')
@section('page_title', 'Riwayat Transaksi')
@section('search_placeholder', 'Cari transaksi...')

@section('content')
<div style="margin-bottom:24px;">
    <div style="font-size:24px; font-weight:600;">Transaksi Saya</div>
    <div style="color:var(--text-muted); font-size:14px;">Riwayat transaksi yang kamu proses.</div>
</div>

<div class="card" style="padding:0; overflow:hidden;">
    <table style="width:100%; border-collapse:collapse; font-size:14px;">
        <thead>
            <tr style="background:#F3F4F5; text-align:left;">
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted);">ID</th>
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted);">Tanggal</th>
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted);">Pelanggan</th>
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted);">Item</th>
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); text-align:right;">Total</th>
                <th style="padding:16px 24px; font-size:12px; letter-spacing:0.6px; text-transform:uppercase; color:var(--text-muted); text-align:center;">Status</th>
                <th style="padding:16px 24px;"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $t)
                <tr style="border-top:1px solid var(--border);">
                    <td style="padding:20px 24px; font-weight:700; color:var(--maroon);">#{{ $t->id_transaksi }}</td>
                    <td style="padding:20px 24px;">
                        <div>{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('d M Y') }}</div>
                        <div style="font-size:11px; color:var(--text-soft);">{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('H:i') }}</div>
                    </td>
                    <td style="padding:20px 24px;">{{ $t->pelanggan->nama_pelanggan ?? 'Walk-in' }}</td>
                    <td style="padding:20px 24px;">
                        {{ $t->detailTransaksi->first()->parfum->nama_parfum ?? '-' }}
                        @if ($t->detailTransaksi->count() > 1)
                            <div style="font-size:11px; color:var(--text-soft);">+{{ $t->detailTransaksi->count() - 1 }} item lainnya</div>
                        @endif
                    </td>
                    <td style="padding:20px 24px; text-align:right; font-weight:700;">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    <td style="padding:20px 24px; text-align:center;">
                        @php
                            $badgeColors = [
                                'selesai' => ['bg' => '#F0FDF4', 'border' => '#BBF7D0', 'text' => '#15803D'],
                                'diproses' => ['bg' => '#FFFBEB', 'border' => '#FDE68A', 'text' => '#B45309'],
                                'dibatalkan' => ['bg' => '#FEF2F2', 'border' => '#FECACA', 'text' => '#BA1A1A'],
                            ];
                            $c = $badgeColors[$t->status_transaksi] ?? $badgeColors['selesai'];
                        @endphp
                        <span style="background:{{ $c['bg'] }}; border:1px solid {{ $c['border'] }}; color:{{ $c['text'] }}; font-size:11px; font-weight:700; padding:4px 12px; border-radius:9999px; text-transform:capitalize;">
                            {{ $t->status_transaksi }}
                        </span>
                    </td>
                    <td style="padding:20px 24px;"><a href="{{ route('kasir.struk.show', $t) }}" style="color:var(--maroon); font-weight:600;">Struk</a></td>
                </tr>
            @empty
                <tr><td colspan="7" style="padding:32px; text-align:center; color:var(--text-muted);">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px;">{{ $transaksi->links() }}</div>
@endsection
