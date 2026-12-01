@extends('layouts.app')
@section('title', 'Bagan - Rangga Wayang Cup')
@section('content')
<h2 class="fw-normal mb-4">Bagan Pertandingan</h2>

@if ($rondes->isEmpty())
    <p class="text-muted">Belum ada bagan pertandingan.</p>
@else
    <div class="d-flex gap-4 overflow-auto pb-2">
        @foreach ($rondes as $ronde => $games)
            <div style="min-width: 260px">
                <div class="fw-semibold mb-3">Ronde {{ $ronde }}</div>
                <div class="d-flex flex-column gap-3">
                    @foreach ($games as $game)
                        <div class="card kartu">
                            <div class="card-body py-2">
                                @foreach ($game->tims as $t)
                                    <div class="d-flex justify-content-between py-1 {{ !$loop->last ? 'border-bottom' : '' }}">
                                        <span>{{ $t->Nama_tim }}</span>
                                        <span class="fw-bold">{{ $t->Skor ?? '-' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection