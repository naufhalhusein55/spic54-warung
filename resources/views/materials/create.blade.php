@extends('layouts.app')

@section('title', 'Tambah Bahan Baku - Warung SPIC_54')

@section('content')
<div class="card" style="max-width: 640px;">
    <h1 style="margin-top: 0;">Tambah Bahan Baku</h1>
    <form method="POST" action="{{ route('materials.store') }}">
        @csrf
        @include('materials._form')
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('materials.index') }}" class="btn">Kembali</a>
        </div>
    </form>
</div>
@endsection