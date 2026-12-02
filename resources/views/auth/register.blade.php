@extends('layouts.app')
@section('title', 'Buat Akun - Rangga Wayang Cup')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6 col-lg-4">
        <div class="card kartu">
            <div class="card-body p-4">
                <h4 class="text-center fw-bold mb-1">Buat Akun Manajemen</h4>
                <p class="text-center text-muted small mb-4">Daftar akun login manual untuk Manajemen Tim</p>

                <form method="POST" action="{{ route('register.attempt') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="Nama_user" value="{{ old('Nama_user') }}"
                               placeholder="Masukkan nama"
                               class="form-control @error('Nama_user') is-invalid @enderror" autofocus>
                        @error('Nama_user') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               placeholder="contoh@gmail.com"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                               placeholder="Minimal 6 karakter"
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                               placeholder="Ulangi password"
                               class="form-control">
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-semibold">Daftar</button>
                </form>

                <div class="text-center mt-3 small">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none">Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection