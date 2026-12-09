@extends('layouts.app')

@section('title', 'Catat Pergerakan Stok - Warung SPIC_54')

@section('content')
<div class="card" style="max-width: 640px;">
    <h1 style="margin-top: 0;">Catat Pergerakan Stok</h1>
    <form method="POST" action="{{ route('stock-logs.store') }}">
        @csrf
        @include('stock_logs._form')
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('stock-logs.index') }}" class="btn">Kembali</a>
        </div>
    </form>
</div>
@endsection