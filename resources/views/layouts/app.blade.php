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
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('dashboard') }}">Warung SPIC_54 Makassar</a>
            <div class="nav-actions">
                @auth
                    <span>{{ auth()->user()->name }} <span class="badge">{{ strtoupper(auth()->user()->role) }}</span></span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn">Keluar</button>
                        <a href="{{ route('dashboard') }}" class="btn">Dashboard</a>
                        <a href="{{ route('materials.index') }}" class="btn">Bahan Baku</a>
                        <a href="{{ route('products.index') }}" class="btn">Menu</a>
                        <a href="{{ route('procurements.index') }}" class="btn">Pengadaan</a>
                        <a href="{{ route('stock-logs.index') }}" class="btn">Pemakaian &amp; Waste</a>
                        <a href="{{ route('sales.index') }}" class="btn">Penjualan</a>
                        <a href="{{ route('stock-opnames.index') }}" class="btn">Stock Opname</a>
                        <a href="{{ route('reports.index') }}" class="btn">Laporan</a>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>