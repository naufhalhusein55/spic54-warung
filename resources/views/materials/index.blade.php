@extends('layouts.app')

@section('title', 'Master Bahan Baku - Warung SPIC_54')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div>
            <h1 style="margin: 0;">Master Bahan Baku</h1>
            <p class="muted" style="margin: 4px 0 0;">Pantau stok bahan baku dan peringatan batas minimum (KF-03 &amp; KF-16).</p>
        </div>
        <a href="{{ route('materials.create') }}" class="btn btn-primary">+ Tambah Bahan Baku</a>
    </div>

    <form method="GET" action="{{ route('materials.index') }}" style="display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, atau kategori..." style="max-width: 300px;">
        <select name="category" style="max-width: 220px;">
    <option value="">Semua Kategori</option>
    @foreach ($categories as $category)
        <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
    @endforeach
</select>
        <label style="display: inline-flex; align-items: center; gap: 6px; margin: 0; font-weight: 500;">
            <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} style="width: auto;">
            Hanya stok menipis
        </label>
        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('materials.index') }}" class="btn">Reset</a>
    </form>

    <div style="overflow-x: auto; margin-top: 18px;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--line); text-align: left;">
                    <th style="padding: 10px;">Kode</th>
                    <th style="padding: 10px;">Nama Bahan</th>
                    <th style="padding: 10px;">Kategori</th>
                    <th style="padding: 10px;">Stok</th>
                    <th style="padding: 10px;">Min. Stok</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($materials as $material)
                    <tr style="border-bottom: 1px solid var(--line);">
                        <td style="padding: 10px;">{{ $material->code }}</td>
                        <td style="padding: 10px;">
                            <a href="{{ route('materials.show', $material) }}" style="font-weight: 600; color: inherit;">{{ $material->name }}</a>
                            @if ($material->storage_location)
                                <div class="muted" style="font-size: 12px;">{{ $material->storage_location }}</div>
                            @endif
                        </td>
                        <td style="padding: 10px;">{{ $material->category }}</td>
                        <td style="padding: 10px;">{{ $material->current_stock }} {{ $material->unit }}</td>
                        <td style="padding: 10px;">{{ $material->min_stock }} {{ $material->unit }}</td>
                        <td style="padding: 10px;">
                            @if ($material->isLowStock())
                                <span class="badge" style="background: var(--danger-bg); color: var(--danger-text);">Perlu Restock</span>
                            @else
                                <span class="badge">Aman</span>
                            @endif
                        </td>
                        <td style="padding: 10px; white-space: nowrap;">
                            <a href="{{ route('materials.edit', $material) }}" class="btn">Edit</a>
                            <form method="POST" action="{{ route('materials.destroy', $material) }}" style="display: inline;" onsubmit="return confirm('Hapus bahan baku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background: var(--danger-bg); color: var(--danger-text);">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 18px; text-align: center;" class="muted">Belum ada data bahan baku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $materials->links() }}
    </div>
</div>
@endsection