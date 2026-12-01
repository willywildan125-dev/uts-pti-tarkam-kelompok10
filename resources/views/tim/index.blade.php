@extends('layouts.app')
@section('title', 'Daftar Tim - Rangga Wayang Cup')

@php
    $logo = function ($nama, $ukuran = 72) {
        $inisial = collect(preg_split('/\s+/', trim($nama)))
            ->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))
            ->take(2)
            ->implode('');

        return sprintf(
            '<svg width="%1$d" height="%1$d" viewBox="0 0 64 72" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="%2$s">'
            . '<path d="M32 2 L60 12 V34 C60 52 46 64 32 70 C18 64 4 52 4 34 V12 Z" fill="#1b5e2f" stroke="#0f3d1d" stroke-width="2"/>'
            . '<path d="M32 8 L54 16 V34 C54 48 43 58 32 63 C21 58 10 48 10 34 V16 Z" fill="none" stroke="#fff" stroke-width="1.5" opacity=".6"/>'
            . '<text x="32" y="43" text-anchor="middle" font-family="Arial, sans-serif" font-size="20" font-weight="700" fill="#fff">%3$s</text>'
            . '</svg>',
            $ukuran,
            e($nama),
            e($inisial)
        );
    };
@endphp

@section('content')
<h2 class="fw-normal mb-4">Daftar Tim</h2>

<div class="row g-4">
    @forelse ($tims as $tim)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card kartu h-100 text-center">
                <div class="card-body py-4">
                    {!! $logo($tim->Nama_tim) !!}
                    <div class="fw-semibold mt-3">{{ $tim->Nama_tim }}</div>
                    <div class="small text-muted">{{ $tim->asal }}</div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada tim.</p>
    @endforelse
</div>
@endsection