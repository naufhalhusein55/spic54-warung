@extends('layouts.app')

@section('title', 'Daftar Akun - Warung SPIC_54')

@section('content')
<div class="card auth-box">
    <h1 style="margin-top: 0;">Daftar Akun</h1>
    <p class="muted">Akun baru otomatis terdaftar sebagai <strong>Karyawan</strong>.</p>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <label for="name">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label for="password">Password (minimal 8 karakter)</label>
        <input id="password" type="password" name="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label for="password_confirmation">Konfirmasi Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        <div style="margin-top: 18px;">
            <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
        </div>
    </form>

    <p class="muted" style="margin-top: 16px; margin-bottom: 0;">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
    </p>
</div>
@endsection