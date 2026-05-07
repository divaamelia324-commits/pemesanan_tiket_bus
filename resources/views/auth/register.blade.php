@extends('layouts.app')

@section('title', 'Register Pengguna')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    
    <div class="col-lg-5">
        <div class="surface p-4 p-lg-5">

            <!-- Header -->
            <div class="mb-4 text-center">
                <h2 class="h5 fw-bold mb-1">Buat Akun</h2>
                <div class="small text-muted">
                    Daftar sebagai pelanggan untuk mulai menggunakan layanan
                </div>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="row g-3">
                @csrf

                <!-- Nama -->
                <div class="col-12">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="col-12">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="col-12">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="col-12">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        class="form-control" required>
                </div>

                <!-- Button -->
                <div class="col-12">
                    <button class="btn btn-brand btn-lg w-100">
                        <i class="bi bi-person-plus me-1"></i> Daftar
                    </button>
                </div>

                <!-- Link ke Login -->
                <div class="col-12 text-center">
                    <div class="small text-muted">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-decoration-none">Masuk di sini</a>
                    </div>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection