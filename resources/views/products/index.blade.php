@extends('layouts.app')

@section('title', 'Daftar Menu Produk - Warung SPIC_54')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div>
            <h1 style="margin: 0;">Daftar Menu Produk</h1>
            <p class="muted" style="margin: 4px 0 0;">Kelola harga jual dan stok siap jual menu Warung SPIC_54 Makassar.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Menu</a>
    </div>

    <form method="GET" action="{{ route('products.index') }}" style="display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari SKU atau nama menu..." style="max-width: 300px;">
        <button type="submit" class="btn">Cari</button>
        <a href="{{ route('products.index') }}" class="btn">Reset</a>
    </form>

    <div style="overflow-x: auto; margin-top: 18px;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--line); text-align: left;">
                    <th style="padding: 10px;">Foto</th>
                    <th style="padding: 10px;">SKU</th>
                    <th style="padding: 10px;">Nama Menu</th>
                    <th style="padding: 10px;">Harga</th>
                    <th style="padding: 10px;">Stok Siap Jual</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr style="border-bottom: 1px solid var(--line);">
                        <td style="padding: 10px;">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 56px; height: 56px; object-fit: cover; border-radius: 8px;">
                            @else
                                <span class="muted" style="font-size: 12px;">Tanpa foto</span>
                            @endif
                        </td>
                        <td style="padding: 10px;">{{ $product->sku }}</td>
                        <td style="padding: 10px;">
                            <a href="{{ route('products.show', $product) }}" style="font-weight: 600; color: inherit;">{{ $product->name }}</a>
                        </td>
                        <td style="padding: 10px;">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td style="padding: 10px;">{{ $product->ready_stock }} porsi</td>
                        <td style="padding: 10px;">
                            @if ($product->is_active)
                                <span class="badge">Aktif</span>
                            @else
                                <span class="badge" style="background: var(--danger-bg); color: var(--danger-text);">Nonaktif</span>
                            @endif
                        </td>
                        <td style="padding: 10px; white-space: nowrap;">
                            <a href="{{ route('products.edit', $product) }}" class="btn">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" style="display: inline;" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background: var(--danger-bg); color: var(--danger-text);">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 18px; text-align: center;" class="muted">Belum ada data menu produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $products->links() }}
    </div>
</div>
@endsection