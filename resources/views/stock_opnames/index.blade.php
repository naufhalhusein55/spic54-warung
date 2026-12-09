@extends('layouts.app')

@section('title', 'Stock Opname - Warung SPIC_54')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div>
            <h1 style="margin: 0;">Stock Opname Bahan Baku</h1>
            <p class="muted" style="margin: 4px 0 0;">Bandingkan stok sistem dengan hasil hitung fisik dan kelola penyesuaian selisih (KF-14 &amp; KF-15).</p>
        </div>
        <a href="{{ route('stock-opnames.create') }}" class="btn btn-primary">+ Catat Stock Opname</a>
    </div>

    <form method="GET" action="{{ route('stock-opnames.index') }}" style="display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap;">
        <input type="date" name="opname_date" value="{{ request('opname_date') }}" style="max-width: 200px;">
        <select name="raw_material_id" style="max-width: 240px;">
            <option value="">Semua Bahan Baku</option>
            @foreach ($materials as $item)
                <option value="{{ $item->id }}" {{ (string) request('raw_material_id') === (string) $item->id ? 'selected' : '' }}>
                    {{ $item->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('stock-opnames.index') }}" class="btn">Reset</a>
    </form>

    <div style="overflow-x: auto; margin-top: 18px;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--line); text-align: left;">
                    <th style="padding: 10px;">Kode</th>
                    <th style="padding: 10px;">Tanggal</th>
                    <th style="padding: 10px;">Bahan Baku</th>
                    <th style="padding: 10px;">Stok Sistem</th>
                    <th style="padding: 10px;">Stok Fisik</th>
                    <th style="padding: 10px;">Selisih</th>
                    <th style="padding: 10px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($opnames as $opname)
                    <tr style="border-bottom: 1px solid var(--line);">
                        <td style="padding: 10px;">{{ $opname->code }}</td>
                        <td style="padding: 10px;">{{ $opname->opname_date->format('d/m/Y') }}</td>
                        <td style="padding: 10px;">
                            <a href="{{ route('stock-opnames.show', $opname) }}" style="font-weight: 600; color: inherit;">
                                {{ $opname->rawMaterial->name ?? '-' }}
                            </a>
                        </td>
                        <td style="padding: 10px;">{{ $opname->system_stock }} {{ $opname->rawMaterial->unit ?? '' }}</td>
                        <td style="padding: 10px;">{{ $opname->physical_stock }} {{ $opname->rawMaterial->unit ?? '' }}</td>
                        <td style="padding: 10px;">
                            <span class="badge" @if((float) $opname->variance !== 0.0) style="background: var(--danger-bg); color: var(--danger-text);" @endif>
                                {{ $opname->variance > 0 ? '+' : '' }}{{ $opname->variance }}
                            </span>
                        </td>
                        <td style="padding: 10px; white-space: nowrap;">
                            <a href="{{ route('stock-opnames.edit', $opname) }}" class="btn">Edit</a>
                            <form method="POST" action="{{ route('stock-opnames.destroy', $opname) }}" style="display: inline;" onsubmit="return confirm('Hapus data stock opname ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background: var(--danger-bg); color: var(--danger-text);">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 18px; text-align: center;" class="muted">Belum ada data stock opname.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $opnames->links() }}
    </div>
</div>
@endsection