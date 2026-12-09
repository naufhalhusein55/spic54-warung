@extends('layouts.app')

@section('title', 'Detail Pengadaan - Warung SPIC_54')

@section('content')
<div class="card" style="max-width: 640px;">
    <h1 style="margin-top: 0;">{{ $procurement->code }}</h1>
    <p class="muted">Tanggal: {{ $procurement->procurement_date->format('d/m/Y') }} · Status: <strong>{{ strtoupper($procurement->status) }}</strong></p>
    <p><strong>Bahan Baku:</strong> {{ $procurement->rawMaterial->name ?? '-' }}</p>
    <p><strong>Pemasok:</strong> {{ $procurement->supplier ?? '-' }}</p>
    <p><strong>Jumlah Diminta:</strong> {{ $procurement->qty_requested }}</p>
    <p><strong>Jumlah Layak / Rusak:</strong> {{ $procurement->qty_accepted }} layak / {{ $procurement->qty_rejected }} rusak</p>
    <p><strong>Total Biaya:</strong> Rp {{ number_format($procurement->total_cost, 0, ',', '.') }}</p>
    <p><strong>Catatan Tanpa Nota:</strong> {{ $procurement->no_receipt_note ?? '-' }}</p>
    <p><strong>Catatan QC:</strong> {{ $procurement->quality_note ?? '-' }}</p>

    @if ($procurement->receipt_photo)
        <p><img src="{{ asset('storage/' . $procurement->receipt_photo) }}" alt="Nota" style="width: 200px; border-radius: 8px;"></p>
    @endif

    <div style="margin-top: 20px; display: flex; gap: 10px;">
        <a href="{{ route('procurements.edit', $procurement) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('procurements.index') }}" class="btn">Kembali</a>
    </div>
</div>
@endsection