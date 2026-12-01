@extends('layouts.app')
@section('title', 'Jadwal Pertandingan - Tarkam Bola')

@php
    // Logo perisai otomatis dari inisial nama tim (tanpa file gambar)
    $logo = function ($nama, $ukuran = 56) {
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
<h2 class="fw-normal mb-4">Jadwal Pertandingan</h2>

<div class="row g-4">
    @forelse ($games as $game)
        @php
            $a = $game->tims[0] ?? null;
            $b = $game->tims[1] ?? null;
            $waktu = \Carbon\Carbon::parse($game->Jadwal)->locale('id')->translatedFormat('l, j M Y • H:i') . ' WIB';
        @endphp
        <div class="col-md-6">
            <div class="card kartu h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between gap-2 pb-3 border-bottom">
                        {!! $logo($a->Nama_tim ?? '?') !!}
                        <div class="text-center fw-bold fs-4">
                            {{ $a->Nama_tim ?? 'TBD' }} vs {{ $b->Nama_tim ?? 'TBD' }}
                            @if ($a && $b && $a->Skor !== null && $b->Skor !== null)
                                <div class="fs-5 text-success">{{ $a->Skor }} - {{ $b->Skor }}</div>
                            @endif
                        </div>
                        {!! $logo($b->Nama_tim ?? '?') !!}
                    </div>
                    <div class="pt-3">
                        <div class="small fw-semibold">tempat, tanggal dan waktu</div>
                        <div class="small text-secondary">📍 {{ $game->lapangan }} • {{ $waktu }}</div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada jadwal pertandingan.</p>
    @endforelse
</div>
@endsection