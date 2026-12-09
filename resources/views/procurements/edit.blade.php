@extends('layouts.app')

@section('title', 'Edit Pengadaan - Warung SPIC_54')

@section('content')
<div class="card" style="max-width: 640px;">
    <h1 style="margin-top: 0;">Edit Pengadaan Bahan</h1>
    <form method="POST" action="{{ route('procurements.update', $procurement) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('procurements._form')
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('procurements.index') }}" class="btn">Kembali</a>
        </div>
    </form>
</div>
@endsection