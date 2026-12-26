@extends('layouts.app')

@section('title', 'Penjualan Harian - Warung SPIC_54')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div>
            <h1 style="margin: 0;">Penjualan Harian &amp; Rekonsiliasi Menu</h1>
            <p class="muted" style="margin: 4px 0 0;">
                Total omzet pada filter aktif: <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
            </p>
        </div>
        <a href="{{ route('sales.create') }}" class="btn btn-primary">+ Catat Penjualan</a>
    </div>

    <form method="GET" action="{{ route('sales.index') }}" style="display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap;">
        <input type="date" name="sale_date" value="{{ request('sale_date') }}" style="max-width: 200px;">
        <select name="product_id" style="max-width: 240px;">
            <option value="">Semua Menu</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" {{ (string) request('product_id') === (string) $product->id ? 'selected' : '' }}>
                    {{ $product->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('sales.index') }}" class="btn">Reset</a>
    </form>

    <div style="overflow-x: auto; margin-top: 18px;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--line); text-align: left;">
                    <th style="padding: 10px;">Kode</th>
                    <th style="padding: 10px;">Tanggal</th>
                    <th style="padding: 10px;">Menu</th>
                    <th style="padding: 10px;">Terjual</th>
                    <th style="padding: 10px;">Stok Akhir</th>
                    <th style="padding: 10px;">Total</th>
                    <th style="padding: 10px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr style="border-bottom: 1px solid var(--line);">
                        <td style="padding: 10px;">{{ $sale->code }}</td>
                        <td style="padding: 10px;">{{ $sale->sale_date->format('d/m/Y') }}</td>
                        <td style="padding: 10px;">
                            <a href="{{ route('sales.show', $sale) }}" style="font-weight: 600; color: inherit;">
                                {{ $sale->product->name ?? '-' }}
                            </a>
                            <div class="muted" style="font-size: 12px;">{{ $sale->payment_method }}</div>
                        </td>
                        <td style="padding: 10px;">{{ $sale->quantity_sold }} porsi</td>
                        <td style="padding: 10px;">{{ $sale->closing_stock ?? '-' }} porsi</td>
                        <td style="padding: 10px;">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                        <td style="padding: 10px; white-space: nowrap;">
                            <a href="{{ route('sales.edit', $sale) }}" class="btn">Edit</a>
                            <form method="POST" action="{{ route('sales.destroy', $sale) }}" style="display: inline;" onsubmit="return confirm('Hapus catatan penjualan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background: var(--danger-bg); color: var(--danger-text);">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 18px; text-align: center;" class="muted">Belum ada data penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $sales->links() }}
    </div>
</div>
@endsection