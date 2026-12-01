@extends('layouts.app')
@section('title', 'Daftar - Rangga Wayang Cup')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="text-center mb-1">⚽ Rangga Wayang Cup</h4>
                <p class="text-center text-muted small mb-4">Buat akun baru</p>

                <form method="POST" action="{{ route('register.attempt') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="Nama_user" value="{{ old('Nama_user') }}"
                               placeholder="Nama lengkap" maxlength="30" autofocus
                               class="form-control @error('Nama_user') is-invalid @enderror">
                        @error('Nama_user') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               placeholder="contoh@gmail.com" maxlength="30"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                               placeholder="Minimal 8 karakter"
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                               placeholder="Ulangi password" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-success w-100">Daftar</button>
                </form>

                <div class="text-center mt-3 small">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none">Masuk</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection@extends('layouts.app')
@section('title', 'Daftar - Rangga Wayang Cup')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="text-center mb-1">⚽ Rangga Wayang Cup</h4>
                <p class="text-center text-muted small mb-4">Buat akun baru</p>

                <form method="POST" action="{{ route('register.attempt') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="Nama_user" value="{{ old('Nama_user') }}"
                               placeholder="Nama lengkap" maxlength="30" autofocus
                               class="form-control @error('Nama_user') is-invalid @enderror">
                        @error('Nama_user') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               placeholder="contoh@gmail.com" maxlength="30"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                               placeholder="Minimal 8 karakter"
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                               placeholder="Ulangi password" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-success w-100">Daftar</button>
                </form>

                <div class="text-center mt-3 small">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none">Masuk</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection