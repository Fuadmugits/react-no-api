@extends('layouts.app')

@section('content')
<div class="auth-wrapper">
    <div class="card auth-card">
        <div class="text-center mb-6">
            <h2 class="mb-4">Masuk ke BukuKas</h2>
            <p class="text-muted">Silakan masukkan email dan password Anda.</p>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            
            <div class="form-group mb-6">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-primary" style="color: var(--primary-color);">Daftar di sini</a></p>
        </div>
    </div>
</div>
@endsection
