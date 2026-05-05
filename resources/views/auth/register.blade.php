@extends('layouts.app')

@section('content')
<div class="auth-wrapper">
    <div class="card auth-card">
        <div class="text-center mb-6">
            <h2 class="mb-4">Daftar Akun Baru</h2>
            <p class="text-muted">Mulai kelola keuangan Anda hari ini.</p>
        </div>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-group mb-6">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-primary" style="color: var(--primary-color);">Masuk di sini</a></p>
        </div>
    </div>
</div>
@endsection
