@extends('layouts.app')

@section('title', 'Detail Penjualan - Warung SPIC_54')

@section('content')
<div class="card" style="max-width: 640px;">
    <h1 style="margin-top: 0;">{{ $sale->code }}</h1>
    <p class="muted">Tanggal: {{ $sale->sale_date->format('d/m/Y') }} · Pembayaran: <strong>{{ $sale->payment_method }}</strong></p>
    <p><strong>Menu:</strong> {{ $sale->product->name ?? '-' }}</p>
    <p><strong>Jumlah Terjual:</strong> {{ $sale->quantity_sold }} porsi</p>
    <p><strong>Stok Akhir Tercatat:</strong> {{ $sale->closing_stock ?? '-' }} porsi</p>
    <p><strong>Harga Satuan:</strong> Rp {{ number_format($sale->unit_price, 0, ',', '.') }}</p>
    <p><strong>Total Penjualan:</strong> Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</p>
    <p><strong>Dicatat Oleh:</strong> {{ $sale->recorder->name ?? '-' }}</p>
    <p><strong>Catatan:</strong> {{ $sale->note ?? '-' }}</p>

    <div style="margin-top: 20px; display: flex; gap: 10px;">
        <a href="{{ route('sales.edit', $sale) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('sales.index') }}" class="btn">Kembali</a>
    </div>
</div>
@endsection