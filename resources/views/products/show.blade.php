@extends('layouts.app')

@section('title', $product->name . ' - Warung SPIC_54')

@section('content')
<div class="card" style="max-width: 640px;">
    <h1 style="margin-top: 0;">{{ $product->name }}</h1>
    <p class="muted">SKU: {{ $product->sku }} · Slug: {{ $product->slug }}</p>

    @if ($product->image)
        <p><img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 180px; height: 180px; object-fit: cover; border-radius: 10px;"></p>
    @endif

    <p><strong>Harga Jual:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
    <p><strong>Stok Siap Jual:</strong> {{ $product->ready_stock }} porsi</p>
    <p>
        <strong>Status:</strong>
        @if ($product->is_active)
            <span class="badge">Aktif</span>
        @else
            <span class="badge" style="background: var(--danger-bg); color: var(--danger-text);">Nonaktif</span>
        @endif
    </p>

    <div style="margin-top: 20px; display: flex; gap: 10px;">
        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('products.index') }}" class="btn">Kembali</a>
    </div>
</div>
@endsection