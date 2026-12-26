<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Warung SPIC_54 Makassar')</title>
    <style>
        :root {
            --bg: #f6f7f5;
            --surface: #ffffff;
            --text: #1b241e;
            --muted: #5c6b61;
            --line: #dfe5e0;
            --primary: #1b5e3a;
            --primary-dark: #13442a;
            --danger-bg: #fdecec;
            --danger-text: #991b1b;
            --success-bg: #e7f6ed;
            --success-text: #14532d;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }
        .container { width: min(1080px, 92%); margin: 32px auto; }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--line);
            padding: 14px 0;
        }
        .topbar-inner {
            width: min(1080px, 92%);
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .brand { font-weight: 700; font-size: 18px; color: var(--primary); text-decoration: none; }
        .nav-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 18px;
        }
        .auth-box { max-width: 440px; margin: 40px auto; }
        label { display: block; font-weight: 600; margin-bottom: 6px; margin-top: 12px; }
        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font: inherit;
            background: #fff;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 9px 15px;
            border: 0;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            background: #e5e7eb;
            color: var(--text);
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .muted { color: var(--muted); }
        .error { color: var(--danger-text); font-size: 13px; margin-top: 4px; }
        .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; }
        .alert-success { background: var(--success-bg); color: var(--success-text); }
        .alert-error { background: var(--danger-bg); color: var(--danger-text); }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: #e8f3ed;
            color: var(--primary);
        }
        .app-shell {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            flex-shrink: 0;
            background: #b8d8a8;
            padding: 20px 16px;
            box-sizing: border-box;
        }
        .brand-box .brand {
            font-weight: 700;
            font-size: 18px;
            text-decoration: none;
            color: inherit;
        }
        .user-box {
            margin-top: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }
        .nav-section-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            opacity: 0.7;
            margin: 16px 0 8px;
        }
        .side-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .side-link {
            display: block;
            padding: 10px 14px;
            border-radius: 10px;
            text-decoration: none;
            color: inherit;
            font-weight: 500;
        }
        .side-link.active,
        .side-link:hover {
            background: #ffffff;
        }
        .app-main {
            flex: 1;
            min-width: 0;
            padding: 24px;
            box-sizing: border-box;
        }
        @media (max-width: 768px) {
            .app-shell {
            flex-direction: column;
        }
        .sidebar {
            width: 100%;
        }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand-box">
            <a class="brand" href="{{ route('dashboard') }}">Warung SPIC_54</a>
            <div class="muted" style="font-size: 12px;">Makassar</div>
        </div>

        @auth
            <div class="user-box">
                <div>{{ auth()->user()->name }}</div>
                <span class="badge">{{ strtoupper(auth()->user()->role) }}</span>
            </div>

            <div class="nav-section-title">MENU UTAMA</div>
            <nav class="side-nav">
                <a href="{{ route('dashboard') }}" class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('materials.index') }}" class="side-link {{ request()->routeIs('materials.*') ? 'active' : '' }}">Bahan Baku</a>
                <a href="{{ route('products.index') }}" class="side-link {{ request()->routeIs('products.*') ? 'active' : '' }}">Menu</a>
                <a href="{{ route('procurements.index') }}" class="side-link {{ request()->routeIs('procurements.*') ? 'active' : '' }}">Pengadaan</a>
                <a href="{{ route('stock-logs.index') }}" class="side-link {{ request()->routeIs('stock-logs.*') ? 'active' : '' }}">Pemakaian &amp; Waste</a>
                <a href="{{ route('sales.index') }}" class="side-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">Penjualan</a>
                <a href="{{ route('stock-opnames.index') }}" class="side-link {{ request()->routeIs('stock-opnames.*') ? 'active' : '' }}">Stock Opname</a>
                <a href="{{ route('reports.index') }}" class="side-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">Laporan</a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" style="margin-top: 16px;">
                @csrf
                <button type="submit" class="btn" style="width: 100%;">Keluar</button>
            </form>
        @else
            <nav class="side-nav">
                <a href="{{ route('login') }}" class="side-link">Masuk</a>
                <a href="{{ route('register') }}" class="side-link">Daftar</a>
            </nav>
        @endauth
    </aside>

    <main class="app-main">
        @if (session('success'))
            <div class="card" style="border-left: 4px solid #16a34a; margin-bottom: 16px;">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>