@extends('layouts.app')

@section('title', 'Laporan Inventori & Penjualan - Warung SPIC_54')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div>
            <h1 style="margin: 0;">Laporan Inventori, Waste &amp; Penjualan</h1>
            <p class="muted" style="margin: 4px 0 0;">Ringkasan operasional Warung SPIC_54 Makassar beserta akses endpoint REST API GET.</p>
        </div>
        <button type="button" onclick="window.print()" class="btn">Cetak / Simpan PDF</button>
    </div>

    <form method="GET" action="{{ route('reports.index') }}" style="display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap;">
        <input type="date" name="start_date" value="{{ $startDate }}" style="max-width: 190px;">
        <input type="date" name="end_date" value="{{ $endDate }}" style="max-width: 190px;">
        <button type="submit" class="btn btn-primary">Terapkan Periode</button>
        <a href="{{ route('reports.index') }}" class="btn">Bulan Ini</a>
    </form>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-top: 18px;">
        <div class="card" style="margin: 0;">
            <div class="muted" style="font-size: 13px;">Biaya Pengadaan</div>
            <div style="font-size: 20px; font-weight: 700; margin-top: 4px;">Rp {{ number_format($summary['procurement_cost'], 0, ',', '.') }}</div>
        </div>
        <div class="card" style="margin: 0;">
            <div class="muted" style="font-size: 13px;">Log Pemakaian Produksi</div>
            <div style="font-size: 20px; font-weight: 700; margin-top: 4px;">{{ $summary['production_usage_count'] }} transaksi</div>
        </div>
        <div class="card" style="margin: 0;">
            <div class="muted" style="font-size: 13px;">Catatan Waste</div>
            <div style="font-size: 20px; font-weight: 700; margin-top: 4px;">{{ $summary['waste_count'] }} transaksi</div>
        </div>
        <div class="card" style="margin: 0;">
            <div class="muted" style="font-size: 13px;">Omzet Penjualan</div>
            <div style="font-size: 20px; font-weight: 700; margin-top: 4px;">Rp {{ number_format($summary['sales_revenue'], 0, ',', '.') }}</div>
        </div>
    </div>

    <h2 style="margin-top: 24px;">Bahan Baku Perlu Restock ({{ $lowStockMaterials->count() }})</h2>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--line); text-align: left;">
                    <th style="padding: 8px;">Kode</th>
                    <th style="padding: 8px;">Nama</th>
                    <th style="padding: 8px;">Stok Saat Ini</th>
                    <th style="padding: 8px;">Batas Minimum</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lowStockMaterials as $mat)
                    <tr style="border-bottom: 1px solid var(--line);">
                        <td style="padding: 8px;">{{ $mat->code }}</td>
                        <td style="padding: 8px;">{{ $mat->name }}</td>
                        <td style="padding: 8px;">{{ $mat->current_stock }} {{ $mat->unit }}</td>
                        <td style="padding: 8px;">{{ $mat->min_stock }} {{ $mat->unit }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 12px; text-align: center;" class="muted">Semua stok bahan baku aman di atas batas minimum.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 style="margin-top: 24px;">Endpoint REST API (GET / JSON)</h2>
    <ul style="margin: 8px 0 0; padding-left: 20px; line-height: 1.8;">
        <li><a href="{{ url('/api/v1/summary') }}" target="_blank">/api/v1/summary</a> — Ringkasan metrik sistem</li>
        <li><a href="{{ url('/api/v1/materials') }}" target="_blank">/api/v1/materials</a> — Daftar bahan baku &amp; status low stock</li>
        <li><a href="{{ url('/api/v1/products') }}" target="_blank">/api/v1/products</a> — Daftar menu &amp; stok siap jual</li>
        <li><a href="{{ url('/api/v1/stock-logs') }}" target="_blank">/api/v1/stock-logs</a> — Riwayat pemakaian, sisa, waste &amp; konsumsi internal</li>
        <li><a href="{{ url('/api/v1/sales') }}" target="_blank">/api/v1/sales</a> — Riwayat penjualan &amp; total omzet</li>
    </ul>
</div>
@endsection