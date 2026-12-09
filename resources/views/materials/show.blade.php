@extends('layouts.app')

@section('title', $material->name . ' - Warung SPIC_54')

@section('content')
<div class="card" style="max-width: 640px;">
    <h1 style="margin-top: 0;">{{ $material->name }}</h1>
    <p class="muted">Kode: {{ $material->code }} · Kategori: {{ $material->category }}</p>
    <p><strong>Lokasi Penyimpanan:</strong> {{ $material->storage_location ?? '-' }}</p>
    <p><strong>Stok Saat Ini:</strong> {{ $material->current_stock }} {{ $material->unit }}</p>
    <p><strong>Batas Minimum Stok:</strong> {{ $material->min_stock }} {{ $material->unit }}</p>
    <p>
        <strong>Status:</strong>
        @if ($material->isLowStock())
            <span class="badge" style="background: var(--danger-bg); color: var(--danger-text);">Perlu Restock</span>
        @else
            <span class="badge">Aman</span>
        @endif
    </p>
    <div style="margin-top: 20px; display: flex; gap: 10px;">
        <a href="{{ route('materials.edit', $material) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('materials.index') }}" class="btn">Kembali</a>
    </div>
</div>
@endsection