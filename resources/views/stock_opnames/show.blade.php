@extends('layouts.app')

@section('title', 'Detail Stock Opname - Warung SPIC_54')

@section('content')
<div class="card" style="max-width: 640px;">
    <h1 style="margin-top: 0;">{{ $opname->code }}</h1>
    <p class="muted">Tanggal: {{ $opname->opname_date->format('d/m/Y') }} · Petugas: <strong>{{ $opname->auditor->name ?? '-' }}</strong></p>
    <p><strong>Bahan Baku:</strong> {{ $opname->rawMaterial->name ?? '-' }}</p>
    <p><strong>Stok Sistem:</strong> {{ $opname->system_stock }} {{ $opname->rawMaterial->unit ?? '' }}</p>
    <p><strong>Stok Fisik:</strong> {{ $opname->physical_stock }} {{ $opname->rawMaterial->unit ?? '' }}</p>
    <p><strong>Selisih:</strong> {{ $opname->variance > 0 ? '+' : '' }}{{ $opname->variance }} {{ $opname->rawMaterial->unit ?? '' }}</p>
    <p><strong>Penyesuaian Stok:</strong> {{ $opname->adjust_stock ? 'Ya (Disesuaikan)' : 'Tidak' }}</p>
    <p><strong>Catatan:</strong> {{ $opname->note ?? '-' }}</p>

    <div style="margin-top: 20px; display: flex; gap: 10px;">
        <a href="{{ route('stock-opnames.edit', $opname) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('stock-opnames.index') }}" class="btn">Kembali</a>
    </div>
</div>
@endsection