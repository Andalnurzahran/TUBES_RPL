<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BRZYLE Perfume - Admin')</title>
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
            border: none; background: none; width: 100%; text-align: left;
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

        .header-right { display: flex; align-items: center; gap: 16px; }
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

        /* Dashboard */
        .page-heading { font-size: 24px; font-weight: 600; margin-bottom: 4px; }
        .page-subheading { font-size: 14px; color: var(--text-muted); margin-bottom: 28px; }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 40px;
        }
        .stat-card { padding: 20px; display: flex; flex-direction: column; gap: 6px; }
        .stat-label { font-size: 12px; color: var(--text-muted); }
        .stat-value { font-size: 24px; font-weight: 700; color: var(--maroon); }

        .section-title { font-size: 20px; font-weight: 600; margin-bottom: 12px; }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }
        .menu-card {
            padding: 24px; display: flex; flex-direction: column; gap: 8px;
            cursor: pointer; transition: transform .15s ease, box-shadow .15s ease;
        }
        .menu-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.06); }
        .menu-card svg { color: var(--maroon); }
        .menu-title { font-size: 16px; font-weight: 600; color: var(--text); }
        .menu-desc { font-size: 13px; color: var(--text-muted); }

        @media (max-width: 1100px) {
            .stat-grid, .menu-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .stat-grid, .menu-grid { grid-template-columns: 1fr; }
        }

        /* Halaman list (Kelola Stok, dsb) */
        .page-toolbar {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 24px; gap: 16px; flex-wrap: wrap;
        }
        .search-box {
            display: flex; align-items: center; gap: 8px;
            background: #F3F4F5; border-radius: 9999px; padding: 9px 16px;
            width: 320px; max-width: 100%;
        }
        .search-box input { border: none; background: none; outline: none; font-size: 14px; width: 100%; color: var(--text); }
        .search-box svg { flex-shrink: 0; opacity: 0.6; }

        table.data-table { width: 100%; border-collapse: collapse; }
        table.data-table th {
            background: #F3F4F5; text-align: left; padding: 12px 16px;
            font-size: 12px; font-weight: 700; letter-spacing: 0.6px;
            text-transform: uppercase; color: var(--text-muted);
        }
        table.data-table th:first-child { border-top-left-radius: 12px; }
        table.data-table th:last-child { border-top-right-radius: 12px; }
        table.data-table td {
            padding: 14px 16px; border-top: 1px solid var(--border);
            font-size: 14px; color: var(--text);
        }
        table.data-table td.strong { font-weight: 600; }
        table.data-table td.actions { display: flex; gap: 14px; align-items: center; }
        .link-edit { color: var(--maroon); font-weight: 600; font-size: 14px; background: none; border: none; padding: 0; }
        .link-delete { color: #B3261E; font-weight: 600; font-size: 13.3px; background: none; border: none; padding: 0; }
        .empty-row td { text-align: center; color: var(--text-muted); padding: 32px 16px; }

        .pagination-wrap { margin-top: 20px; }
        .pagination-wrap nav ul { display: flex; gap: 4px; list-style: none; }

        /* Form (tambah/edit) */
        .form-card { padding: 28px; max-width: 560px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--text); }
        .form-group input, .form-group select {
            width: 100%; padding: 10px 14px; border: 1px solid var(--border);
            border-radius: 8px; font-size: 14px; font-family: inherit; color: var(--text);
            background: #fff;
        }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: var(--maroon); }
        .form-error { color: #B3261E; font-size: 12px; margin-top: 4px; }
        .form-actions { display: flex; gap: 12px; margin-top: 24px; }
        .btn-link { color: var(--text-muted); font-weight: 600; font-size: 14px; display: flex; align-items: center; padding: 10px 20px; }

        /* Filter bar (Riwayat Transaksi, Laporan) */
        .filter-bar {
            display: flex; align-items: flex-end; gap: 10px; flex-wrap: wrap;
            margin-bottom: 4px;
        }
        .filter-field { display: flex; flex-direction: column; gap: 6px; }
        .filter-field label { font-size: 13px; font-weight: 600; color: var(--text-soft); }
        .filter-field input, .filter-field select {
            padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px;
            font-size: 14px; font-family: inherit; color: var(--text); background: #fff;
        }
        .filter-field input:focus, .filter-field select:focus { outline: none; border-color: var(--maroon); }
        .filter-apply { padding: 10px 20px; }
        .filter-reset { margin-left: auto; color: var(--maroon); font-weight: 600; font-size: 14px; align-self: center; }

        .badge { display: inline-block; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 9999px; text-transform: capitalize; }
        .badge-selesai { background: #F0FDF4; border: 1px solid #BBF7D0; color: #15803D; }
        .badge-diproses { background: #FFFBEB; border: 1px solid #FDE68A; color: #B45309; }
        .badge-dibatalkan { background: #FEF2F2; border: 1px solid #FECACA; color: #BA1A1A; }

        .detail-card { padding: 28px; max-width: 640px; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 14px; }
        .detail-row:last-child { border-bottom: none; }
        .detail-row .label { color: var(--text-muted); }
        .detail-row .value { font-weight: 600; color: var(--text); }
        .item-list { margin-top: 8px; }
        .item-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 14px; }
        .item-row:last-child { border-bottom: none; }

        /* Laporan Penjualan */
        .summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
        .summary-card { padding: 20px; display: flex; flex-direction: column; gap: 6px; }
        .summary-label { font-size: 12px; color: var(--text-muted); }
        .summary-value { font-size: 22px; font-weight: 700; color: var(--maroon); }

        .chart-card { padding: 24px; margin-bottom: 24px; }
        .chart-title { font-size: 16px; font-weight: 600; margin-bottom: 14px; }
        .chart-bars { display: flex; align-items: flex-end; justify-content: center; gap: 6px; height: 160px; }
        .chart-col { flex: 1; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; }
        .chart-bar { width: 100%; background: var(--maroon); border-radius: 4px 4px 0 0; min-height: 2px; }
        .chart-label { font-size: 10px; color: var(--text-muted); margin-top: 6px; white-space: nowrap; }

        @media (max-width: 900px) {
            .summary-grid { grid-template-columns: 1fr; }
        }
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
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10l9-7 9 7v9a2 2 0 0 1-2 2h-4v-6H9v6H5a2 2 0 0 1-2-2z"/></svg>
                Dashboard
            </a>
        </nav>
        <div class="nav-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="header">
            <div class="header-title">@yield('page_title', 'BRZYLE Perfume')</div>
            <div class="header-right">
                <div class="user-chip">
                    <div class="avatar">{{ strtoupper(substr(auth('admin')->user()->nama_admin, 0, 1)) }}</div>
                    <div class="user-meta">
                        <div class="user-name">{{ auth('admin')->user()->nama_admin }}</div>
                        <div class="user-role">Admin</div>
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
