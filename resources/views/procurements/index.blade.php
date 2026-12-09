@extends('layouts.app')

@section('title', 'Pengadaan & Penerimaan - Warung SPIC_54')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
        <div>
            <h1 style="margin: 0;">Pengadaan &amp; Penerimaan Bahan</h1>
            <p class="muted" style="margin: 4px 0 0;">Catat kebutuhan bahan, pembelian, nota, dan penerimaan stok layak.</p>
        </div>
        <a href="{{ route('procurements.create') }}" class="btn btn-primary">+ Catat Pengadaan</a>
    </div>

    <form method="GET" action="{{ route('procurements.index') }}" style="display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap;">
        <select name="status" style="max-width: 220px;">
            <option value="">Semua Status</option>
            <option value="requested" {{ request('status') === 'requested' ? 'selected' : '' }}>Diajukan</option>
            <option value="purchased" {{ request('status') === 'purchased' ? 'selected' : '' }}>Sudah Dibeli</option>
            <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>Diterima</option>
        </select>
        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('procurements.index') }}" class="btn">Reset</a>
    </form>

    <div style="overflow-x: auto; margin-top: 18px;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--line); text-align: left;">
                    <th style="padding: 10px;">Kode</th>
                    <th style="padding: 10px;">Tanggal</th>
                    <th style="padding: 10px;">Bahan Baku</th>
                    <th style="padding: 10px;">Diminta</th>
                    <th style="padding: 10px;">Layak / Rusak</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($procurements as $item)
                    <tr style="border-bottom: 1px solid var(--line);">
                        <td style="padding: 10px;">{{ $item->code }}</td>
                        <td style="padding: 10px;">{{ $item->procurement_date->format('d/m/Y') }}</td>
                        <td style="padding: 10px;">
                            <a href="{{ route('procurements.show', $item) }}" style="font-weight: 600; color: inherit;">
                                {{ $item->rawMaterial->name ?? '-' }}
                            </a>
                        </td>
                        <td style="padding: 10px;">{{ $item->qty_requested }} {{ $item->rawMaterial->unit ?? '' }}</td>
                        <td style="padding: 10px;">{{ $item->qty_accepted }} layak / {{ $item->qty_rejected }} rusak</td>
                        <td style="padding: 10px;"><span class="badge">{{ strtoupper($item->status) }}</span></td>
                        <td style="padding: 10px; white-space: nowrap;">
                            <a href="{{ route('procurements.edit', $item) }}" class="btn">Edit</a>
                            <form method="POST" action="{{ route('procurements.destroy', $item) }}" style="display: inline;" onsubmit="return confirm('Hapus data pengadaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="background: var(--danger-bg); color: var(--danger-text);">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 18px; text-align: center;" class="muted">Belum ada data pengadaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $procurements->links() }}
    </div>
</div>
@endsection