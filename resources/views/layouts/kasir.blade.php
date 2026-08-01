<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BRZYLE Perfume')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon: #9A3F5F;
            --maroon-dark: #671738;
            --pink: #E97FA1;
            --pink-light: #FFD9E2;
            --pink-tint: #EDDFE2;
            --bg: #F8F9FA;
            --card: #FFFFFF;
            --text: #191C1D;
            --text-muted: #655C5F;
            --text-soft: #544246;
            --border: rgba(217, 192, 197, 0.3);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        a { text-decoration: none; color: inherit; }
        button { font-family: inherit; cursor: pointer; }

        .app { display: flex; min-height: 100vh; }

        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--bg);
            box-shadow: 4px 0 20px rgba(0,0,0,0.03);
            display: flex;
            flex-direction: column;
            padding: 32px 0;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .brand { padding: 0 24px 40px; }
        .brand-name { font-size: 28px; font-weight: 700; letter-spacing: 2.8px; color: var(--maroon); line-height: 1; }
        .brand-sub { font-size: 11px; font-weight: 600; letter-spacing: 3px; color: var(--text-muted); margin-top: 6px; }

        .nav { flex: 1; padding: 0 8px; display: flex; flex-direction: column; gap: 4px; }
        .nav-link {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 16px; border-radius: 8px;
            font-size: 15px; color: var(--text-muted); font-weight: 500;
        }
        .nav-link:hover { background: rgba(154,63,95,0.06); }
        .nav-link.active { background: var(--pink-tint); color: var(--maroon); font-weight: 700; }
        .nav-link svg { flex-shrink: 0; }

        .nav-footer { padding: 8px 16px 0; border-top: 1px solid var(--border); margin: 16px 8px 0; padding-top: 16px; }

        .main { flex: 1; min-width: 0; }
        .header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 32px; background: rgba(248,249,250,0.85); backdrop-filter: blur(6px);
            position: sticky; top: 0; z-index: 5; border-bottom: 1px solid var(--border);
        }
        .header-title { font-size: 20px; font-weight: 700; color: var(--maroon); }
        .search-box {
            display: flex; align-items: center; gap: 8px;
            background: #F3F4F5; border-radius: 9999px; padding: 9px 16px;
            width: 320px; max-width: 40vw;
        }
        .search-box input { border: none; background: none; outline: none; font-size: 14px; width: 100%; color: var(--text); }
        .search-box svg { flex-shrink: 0; opacity: 0.6; }

        .header-right { display: flex; align-items: center; gap: 16px; }
        .cart-badge {
            position: relative; width: 40px; height: 40px; border-radius: 9999px;
            display: flex; align-items: center; justify-content: center;
            background: var(--pink-tint);
        }
        .cart-badge .count {
            position: absolute; top: -4px; right: -4px; background: var(--maroon-dark);
            color: #fff; font-size: 10px; font-weight: 700; border-radius: 9999px;
            min-width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;
            border: 2px solid #fff;
        }
        .user-chip { display: flex; align-items: center; gap: 10px; }
        .avatar {
            width: 40px; height: 40px; border-radius: 9999px; background: var(--maroon);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px; border: 2px solid var(--pink-light);
        }
        .user-meta { line-height: 1.3; }
        .user-name { font-size: 13px; font-weight: 700; color: var(--text); }
        .user-role { font-size: 10px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: var(--text-soft); }

        .content { padding: 32px; }

        .card { background: var(--card); border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
        .btn-primary {
            background: var(--maroon); color: #fff; border: none; border-radius: 8px;
            padding: 10px 20px; font-weight: 600; font-size: 14px;
        }
        .btn-primary:hover { background: var(--maroon-dark); }
        .btn-outline {
            background: #fff; color: var(--maroon); border: 1px solid var(--maroon); border-radius: 8px;
            padding: 10px 20px; font-weight: 600; font-size: 14px;
        }
        .flash {
            padding: 10px 16px; border-radius: 8px; font-size: 14px; margin-bottom: 16px;
        }
        .flash-ok { background: #eaf6ec; color: #1e7a34; }
        .flash-err { background: #fdecea; color: #b3261e; }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-name">BRZYLE</div>
            <div class="brand-sub">PERFUME</div>
        </div>
        <nav class="nav">
            <a href="{{ route('kasir.dashboard') }}" class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10l9-7 9 7v9a2 2 0 0 1-2 2h-4v-6H9v6H5a2 2 0 0 1-2-2z"/></svg>
                Beranda
            </a>
            <a href="{{ route('kasir.produk.index') }}" class="nav-link {{ request()->routeIs('kasir.produk.*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7H4a1 1 0 00-1 1v11a2 2 0 002 2h14a2 2 0 002-2V8a1 1 0 00-1-1z"/><path d="M16 7V5a4 4 0 00-8 0v2"/></svg>
                Produk
            </a>
            <a href="{{ route('kasir.botol.index') }}" class="nav-link {{ request()->routeIs('kasir.botol.*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 2h4M9 22h6a1 1 0 001-1v-8.34a4 4 0 00-1-2.64L14 8V4h1V2H9v2h1v4l-1 2.02a4 4 0 00-1 2.64V21a1 1 0 001 1z"/></svg>
                Botol
            </a>
            <a href="{{ route('kasir.keranjang.index') }}" class="nav-link {{ request()->routeIs('kasir.keranjang.*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2l1.5 5M6 2H2M6 2l1.5 5m0 0L9 12h9l3-7H7.5zM9 12l-1 5h11M9 17a2 2 0 100 4 2 2 0 000-4zm10 0a2 2 0 100 4 2 2 0 000-4z"/></svg>
                Keranjang
                @if($cartCount > 0)
                    <span style="margin-left:auto; background:var(--maroon); color:#fff; font-size:11px; font-weight:700; border-radius:9999px; min-width:20px; height:20px; display:flex; align-items:center; justify-content:center;">{{ $cartCount }}</span>
                @endif
            </a>
            <a href="{{ route('kasir.transaksi.index') }}" class="nav-link {{ request()->routeIs('kasir.transaksi.*') || request()->routeIs('kasir.struk.*') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/><path d="M9 15h6M9 11h6M9 19h3"/></svg>
                Transaksi
            </a>
        </nav>
        <div class="nav-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link" style="width:100%; border:none; background:none; text-align:left;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="header">
            <div class="header-title">@yield('page_title', 'BRZYLE Perfume')</div>
            @hasSection('search_placeholder')
                <form method="GET" class="search-box">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    @foreach (request()->except(['search', 'page']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="@yield('search_placeholder', 'Cari...')">
                </form>
            @else
                <div></div>
            @endif
            <div class="header-right">
                <a href="{{ route('kasir.keranjang.index') }}" class="cart-badge">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9A3F5F" stroke-width="2"><path d="M6 2l1.5 5M6 2H2M6 2l1.5 5m0 0L9 12h9l3-7H7.5zM9 12l-1 5h11M9 17a2 2 0 100 4 2 2 0 000-4zm10 0a2 2 0 100 4 2 2 0 000-4z"/></svg>
                    @if($cartCount > 0)<span class="count">{{ $cartCount }}</span>@endif
                </a>
                <div class="user-chip">
                    <div class="avatar">{{ strtoupper(substr(auth('kasir')->user()->nama_kasir, 0, 1)) }}</div>
                    <div class="user-meta">
                        <div class="user-name">{{ auth('kasir')->user()->nama_kasir }}</div>
                        <div class="user-role">Kasir</div>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            @if (session('status'))
                <div class="flash flash-ok">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="flash flash-err">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
