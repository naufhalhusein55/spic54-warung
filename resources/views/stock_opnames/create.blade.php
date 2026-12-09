@extends('layouts.app')

@section('title', 'Catat Stock Opname - Warung SPIC_54')

@section('content')
<div class="card" style="max-width: 640px;">
    <h1 style="margin-top: 0;">Catat Stock Opname</h1>
    <form method="POST" action="{{ route('stock-opnames.store') }}">
        @csrf
        @include('stock_opnames._form')
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('stock-opnames.index') }}" class="btn">Kembali</a>
        </div>
    </form>
</div>
@endsection