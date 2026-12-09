@extends('layouts.app')

@section('title', 'Edit Stock Opname - Warung SPIC_54')

@section('content')
<div class="card" style="max-width: 640px;">
    <h1 style="margin-top: 0;">Edit Stock Opname</h1>
    <form method="POST" action="{{ route('stock-opnames.update', $opname) }}">
        @csrf
        @method('PUT')
        @include('stock_opnames._form')
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('stock-opnames.index') }}" class="btn">Kembali</a>
        </div>
    </form>
</div>
@endsection