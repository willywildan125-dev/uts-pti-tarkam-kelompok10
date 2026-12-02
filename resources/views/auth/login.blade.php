@extends('layouts.app')
@section('title', 'Login - Rangga Wayang Cup')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6 col-lg-4">
        <div class="card kartu">
            <div class="card-body p-4">
                <h4 class="text-center fw-bold mb-1">Rangga Wayang Cup</h4>
                <p class="text-center text-muted small mb-4">Masuk sebagai Operator atau Manajemen Tim</p>

                <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               placeholder="contoh@gmail.com"
                               class="form-control @error('email') is-invalid @enderror" autofocus>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                               placeholder="Masukkan password"
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-semibold">Masuk</button>
                </form>

                <div class="text-center mt-3 small">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">Buat Akun Manajemen</a>
                </div>
                <div class="text-center mt-2">
                    <a href="{{ route('beranda') }}" class="text-decoration-none small text-secondary">
                        &larr; Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection