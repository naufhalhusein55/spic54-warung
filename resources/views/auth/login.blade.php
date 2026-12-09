@extends('layouts.app')

@section('title', 'Masuk - Warung SPIC_54')

@section('content')
<div class="card auth-box">
    <h1 style="margin-top: 0;">Masuk Sistem</h1>
    <p class="muted">Persediaan Bahan Baku &amp; Pencatatan Penjualan Warung SPIC_54 Makassar.</p>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <div style="margin-top: 18px;">
            <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
        </div>
    </form>

    <p class="muted" style="margin-top: 16px; margin-bottom: 0;">
        Belum punya akun karyawan? <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
</div>
@endsection