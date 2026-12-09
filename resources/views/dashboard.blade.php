@extends('layouts.app')

@section('title', 'Dashboard - Warung SPIC_54')

@section('content')
<div class="card">
    <h1 style="margin-top: 0;">Halo, {{ $user->name }}</h1>
    <p class="muted">
        Peran aktif: <strong>{{ strtoupper($user->role) }}</strong> · Warung SPIC_54 Makassar
    </p>

    @if ($user->isPemilik())
        <p>Akses penuh: Kelola akun, bahan baku, menu, pengadaan &amp; penerimaan, pemakaian/waste, penjualan, stock opname, dan laporan.</p>
    @elseif ($user->isPengawas())
        <p>Akses pengawas: Pantau stok, catat stock opname &amp; selisih, catat penjualan harian, dan lihat laporan.</p>
    @else
        <p>Akses karyawan: Laporkan kebutuhan bahan, catat penerimaan, pemakaian produksi, sisa, waste, dan konsumsi internal.</p>
    @endif
</div>
@endsection