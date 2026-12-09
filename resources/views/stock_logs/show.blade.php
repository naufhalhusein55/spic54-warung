@extends('layouts.app')

@section('title', 'Detail Catatan Stok - Warung SPIC_54')

@section('content')
<div class="card" style="max-width: 640px;">
    <h1 style="margin-top: 0;">{{ $log->code }}</h1>
    <p class="muted">Tanggal: {{ $log->log_date->format('d/m/Y') }} · Jenis: <strong>{{ $log->typeLabel() }}</strong></p>
    <p><strong>Bahan Baku:</strong> {{ $log->rawMaterial->name ?? '-' }}</p>
    @if ($log->product)
        <p><strong>Menu Terkait:</strong> {{ $log->product->name }}</p>
    @endif
    <p><strong>Jumlah:</strong> {{ $log->quantity }} {{ $log->rawMaterial->unit ?? '' }}</p>
    <p><strong>Stok:</strong> {{ $log->stock_before }} → {{ $log->stock_after }} {{ $log->rawMaterial->unit ?? '' }}</p>
    <p><strong>Dicatat Oleh:</strong> {{ $log->recorder->name ?? '-' }}</p>
    <p><strong>Keterangan:</strong> {{ $log->note ?? '-' }}</p>

    <div style="margin-top: 20px; display: flex; gap: 10px;">
        <a href="{{ route('stock-logs.edit', $log) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('stock-logs.index') }}" class="btn">Kembali</a>
    </div>
</div>
@endsection