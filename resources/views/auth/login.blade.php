@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-light px-3">
    <div class="card shadow border-0" style="max-width: 420px; width: 100%;">
        <div class="card-body p-4">
            <h3 class="mb-1">Sistem Informasi Kasir</h3>
            <p class="text-muted mb-4">Masuk untuk mengelola transaksi.</p>
            @include('layouts.flash')
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-primary w-100">Login</button>
            </form>
            <div class="small text-muted mt-3">
                Admin: admin@example.com / password<br>
                Kasir: kasir@example.com / password
            </div>
        </div>
    </div>
</div>
@endsection
