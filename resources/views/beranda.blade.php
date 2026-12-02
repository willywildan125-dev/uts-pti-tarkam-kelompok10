@extends('layouts.app')
@section('title', 'Beranda - Rangga Wayang Cup')

@push('styles')
<style>
    .hero-turnamen {
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 14px 36px rgba(13, 43, 24, .25);
    }
    .hero-turnamen img {
        width: 100%;
        height: auto;
        display: block;
    }
</style>
@endpush

@section('content')
<div class="hero-turnamen my-2">
    <img src="{{ asset('images/banner-turnamen.jpg') }}" alt="Banner Rangga Wayang Cup">
</div>

<div class="row g-3 mt-3">
    <div class="col-md-4">
        <div class="card kartu h-100">
            <div class="card-body p-4">
                <div class="fw-bold text-success mb-1">Format Kompetisi</div>
                <div class="text-muted small">Sistem gugur (knockout) mulai dari Perempat Final, Semi Final, hingga Final.</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card kartu h-100">
            <div class="card-body p-4">
                <div class="fw-bold text-success mb-1">Sportivitas Tinggi</div>
                <div class="text-muted small">Setiap tim wajib menjunjung fair play dan mematuhi aturan kartu serta sanksi resmi.</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card kartu h-100">
            <div class="card-body p-4">
                <div class="fw-bold text-success mb-1">Jadwal &amp; Bagan Live</div>
                <div class="text-muted small">Pantau jadwal pertandingan, skor terbaru, dan daftar tim peserta secara langsung.</div>
            </div>
        </div>
    </div>
</div>
@endsection
