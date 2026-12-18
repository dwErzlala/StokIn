@extends('layouts.guest')

@section('title', 'Login - Sistem Inventaris Barang')

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-4">
        <h5 class="card-title fw-bold mb-3">Login Akun</h5>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="nama@email.com" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                <label for="remember" class="form-check-label small">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </button>
        </form>

        <hr class="my-3">
        <p class="text-center small mb-2">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </p>
        <div class="bg-light p-2 rounded small text-muted">
            <div><strong>Demo Admin:</strong> admin@inventaris.test / password</div>
            <div><strong>Demo User:</strong> user@inventaris.test / password</div>
        </div>
    </div>
</div>
@endsection
