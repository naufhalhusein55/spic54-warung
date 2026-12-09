@extends('layouts.app')

@section('title', 'Pemakaian & Waste Bahan - Warung SPIC_54')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div>
            <h1 style="margin: 0;">Pemakaian, Sisa, Waste &amp; Konsumsi Internal</h1>
            <p class="muted" style="margin: 4px 0 0;">Catat pergerakan stok harian secara ringkas dan akurat.</p>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <a href="{{ route('stock-logs.create', ['type' => 'production_usage']) }}" class="btn btn-primary">+ Pemakaian Produksi</a>
            <a href="{{ route('stock-logs.create', ['type' => 'waste']) }}" class="btn">+ Catat Waste</a>
            <a href="{{ route('stock-logs.create', ['type' => 'leftover']) }}" class="btn">+ Sisa Bahan</a>
            <a href="{{ route('stock-logs.create', ['type' => 'internal_consumption']) }}" class="btn">+ Konsumsi Internal</a>
        </div>
    </div>

    <form method="GET" action="{{ route('stock-logs.index') }}" style="display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap;">
        <select name="type" style="max-width: 240px;">
            <option value="">Semua Jenis</option>
            <option value="production_usage" {{ request('type') === 'production_usage' ? 'selected' : '' }}>Pemakaian Produksi</option>
            <option value="leftover" {{ request('type') === 'leftover' ? 'selected' : '' }}>Sisa Bahan</option>
            <option value="waste" {{ request('type') === 'waste' ? 'selected' : '' }}>Waste / Rusak</option>
            <option value="internal_consumption" {{ request('type') === 'internal_consumption' ? 'selected' : '' }}>Konsumsi Internal</option>
        </select>

        <select name="raw_material_id" style="max-width: 240px;">
            <option value="">Semua Bahan Baku</option>
            @foreach ($materials as $item)
                <option value="{{ $item->id }}" {{ (string) request('raw_material_id') === (string) $item->id ? 'selected' : '' }}>
                    {{ $item->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('stock-logs.index') }}" class="btn">Reset</a>
    </form>

    <div style="overflow-x: auto; margin-top: 18px;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--line); text-align: left;">
                    <th style="padding: 10px;">Kode</th>
                    <th style="padding: 10px;">Tanggal</th>
                    <th style="padding: 10px;">Jenis</th>
                    <th style="padding: 10px;">Bahan Baku</th>
                    <th style="padding: 10px;">Jumlah</th>
                    <th style="padding: 10px;">Stok (Sebelum → Sesudah)</th>
                    <th style="padding: 10px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr style="border-bottom: 1px solid var(--line);">
                        <td style="padding: 10px;">{{ $log->code }}</td>
                        <td style="padding: 10px;">{{ $log->log_date->format('d/m/Y') }}</td>
                        <td style="padding: 10px;">
                            <span class="badge" @if($log->type === 'waste') style="background: var(--danger-bg); color: var(--danger-text);" @endif>
                                {{ $log->typeLabel() }}
                            </span>
                        </td>
                        <td style="padding: 10px;">
                            <a href="{{ route('stock-logs.show', $log) }}" style="font-weight: 600; color: inherit;">
                                {{ $log->rawMaterial->name ?? '-' }}
                            </a>
                            @if ($log->product)
                                <div class="muted" style="font-size: 12px;">Menu: {{ $log->product->name }}</div>
                            @endif
                        </td>
                        <td style="padding: 10px;">{{ $log->quantity }} {{ $log->rawMaterial->unit ?? '' }}</td>
                        <td style="padding: 10px;">{{ $log->stock_before }} → {{ $log->stock_after }} {{ $log->rawMaterial->unit ?? '' }}</td>
                        <td style="padding: 10px; white-space: nowrap;">
                            <a href="{{ route('stock-logs.edit', $log) }}" class="btn">Edit</a>
                            <form method="POST" action="{{ route('stock-logs.destroy', $log) }}" style="display: inline;" onsubmit="return confirm('Hapus catatan stok ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background: var(--danger-bg); color: var(--danger-text);">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 18px; text-align: center;" class="muted">Belum ada catatan pergerakan stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $logs->links() }}
    </div>
</div>
@endsection