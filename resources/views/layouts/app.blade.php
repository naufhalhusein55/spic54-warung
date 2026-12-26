<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Warung SPIC_54 Makassar')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* 1. Variabel warna */
        :root {
            --bg: #FFF5E5;
            --surface: #ffffff;
            --text: #514239;
            --muted: #7d6c61;
            --line: #efe2cc;
            --leaf-soft: #B9D995;
            --leaf: #83B66D;
            --banana: #FFDA78;
            --coral: #F5AD91;
            --wood: #D99B65;
        }

        /* 2. Dasar */
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }
        h1, h2, h3 { line-height: 1.25; margin-top: 0; }
        a { color: inherit; }

        /* 3. Kerangka halaman */
        .app-shell { display: flex; min-height: 100vh; }
        .sidebar {
            width: 250px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            background: var(--leaf-soft);
        }
        .app-main { flex: 1; min-width: 0; padding: 32px; }

        /* 4. Isi sidebar */
        .brand { display: block; font-size: 20px; font-weight: 800; text-decoration: none; }
        .user-box {
            margin-top: 20px;
            padding: 12px 14px;
            border-radius: 14px;
            background: var(--bg);
            font-weight: 600;
        }
        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 999px;
            background: var(--banana);
            font-size: 12px;
            font-weight: 700;
        }
        .nav-section-title { font-size: 13px; font-weight: 700; margin: 22px 0 8px; }
        .side-nav { display: flex; flex-direction: column; gap: 4px; }
        .side-link {
            padding: 10px 14px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            transition: background .2s;
        }
        .side-link:hover { background: rgba(255, 255, 255, .55); }
        .side-link.active { background: var(--surface); font-weight: 700; box-shadow: inset 4px 0 0 var(--wood); }
        .logout { margin-top: auto; padding-top: 20px; }
        .logout .btn { width: 100%; }

        /* 5. Komponen untuk halaman lain */
        .container { width: min(1080px, 100%); margin: 0 auto; }
        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 18px;
        }
        .auth-box { max-width: 440px; margin: 40px auto; }
        label { display: block; font-weight: 600; margin: 14px 0 6px; }
        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d9c9b0;
            border-radius: 10px;
            background: var(--surface);
            color: inherit;
            font: inherit;
        }
        input[type="checkbox"], input[type="radio"] { width: auto; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 8px 18px;
            border: 0;
            border-radius: 10px;
            background: var(--surface);
            color: var(--text);
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-primary { background: var(--leaf); color: #25301f; }
        .btn:hover { filter: brightness(.95); }
        :focus-visible { outline: 3px solid var(--wood); outline-offset: 2px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid var(--line); }
        th { background: var(--bg); }
        .muted { color: var(--muted); }
        .error { color: #9f2d20; font-size: 13px; margin-top: 4px; }
        .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 18px; font-weight: 600; }
        .alert-success { background: var(--leaf-soft); }
        .alert-error { background: var(--coral); }

        /* 6. Tampilan HP */
        @media (max-width: 768px) {
            .app-shell { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; }
            .side-nav { flex-direction: row; overflow-x: auto; }
            .side-link { white-space: nowrap; }
            .app-main { padding: 18px; }
            table { display: block; overflow-x: auto; }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div>
            <a class="brand" href="{{ route('dashboard') }}">Warung SPIC_54</a>
            <div style="font-size: 13px;">Makassar</div>
        </div>

        @auth
            <div class="user-box">
                <div>{{ auth()->user()->name }}</div>
                <span class="badge">{{ ucfirst(auth()->user()->role) }}</span>
            </div>

            <div class="nav-section-title">Menu utama</div>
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

            <form class="logout" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn">Keluar</button>
            </form>
        @else
            <nav class="side-nav" style="margin-top: 20px;">
                <a href="{{ route('login') }}" class="side-link {{ request()->routeIs('login') ? 'active' : '' }}">Masuk</a>
                <a href="{{ route('register') }}" class="side-link {{ request()->routeIs('register') ? 'active' : '' }}">Daftar</a>
            </nav>
        @endauth
    </aside>

    <main class="app-main">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>