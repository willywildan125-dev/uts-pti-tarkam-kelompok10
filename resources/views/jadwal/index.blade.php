@extends('layouts.app')
@section('title', 'Jadwal Pertandingan - Rangga Wayang Cup')

@section('content')
@php
    $isOperator = auth()->check() && auth()->user()->role === 'operator';
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fw-semibold mb-0">Jadwal Pertandingan</h2>
        <div class="small text-muted">
            @if ($isOperator)
                Atur tanggal, tempat, dan jam pertandingan.
            @else
                Jadwal resmi pertandingan dan ringkasan bagan turnamen.
            @endif
        </div>
    </div>

    @if ($isOperator)
        <button class="btn btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
            + Tambah Jadwal
        </button>
    @endif
</div>

<div class="row g-4">
    @forelse ($games as $game)
        @php
            $a = $game->tims->get(0);
            $b = $game->tims->get(1);
            $dt = \Carbon\Carbon::parse($game->Jadwal);
            $waktu = $dt->locale('id')->translatedFormat('l, j M Y • H:i') . ' WIB';
            $rondeLabel = match ((int) $game->Ronde) {
                1 => 'Perempat Final',
                2 => 'Semi Final',
                3 => 'Final',
                default => 'Ronde ' . $game->Ronde,
            };
        @endphp
        <div class="col-md-6">
            <div class="card kartu h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success-subtle text-success">{{ $rondeLabel }}</span>
                            @if ($a && $b && $a->pivot->Skor !== null && $b->pivot->Skor !== null)
                                <span class="badge bg-dark">
                                    Skor: {{ $a->pivot->Skor }} - {{ $b->pivot->Skor }}
                                    @if ($a->pivot->Penalti !== null && $b->pivot->Penalti !== null)
                                        (P: {{ $a->pivot->Penalti }}-{{ $b->pivot->Penalti }})
                                    @endif
                                </span>
                            @else
                                <span class="badge bg-light text-muted border">Belum Bertanding</span>
                            @endif
                        </div>

                        <div class="py-3 border-bottom d-flex align-items-center justify-content-center gap-2 flex-wrap text-center">
                            @if ($a?->logo_url)
                                <img src="{{ $a->logo_url }}" alt="{{ $a->Nama_tim }}" class="rounded object-fit-contain" style="width: 34px; height: 34px;">
                            @endif
                            <div class="fw-bold fs-4">
                                {{ $a->Nama_tim ?? 'TBD' }}
                                <span class="text-muted fw-normal mx-1">vs</span>
                                {{ $b->Nama_tim ?? 'TBD' }}
                            </div>
                            @if ($b?->logo_url)
                                <img src="{{ $b->logo_url }}" alt="{{ $b->Nama_tim }}" class="rounded object-fit-contain" style="width: 34px; height: 34px;">
                            @endif
                        </div>
                    </div>

                    <div class="pt-3 d-flex flex-wrap justify-content-between align-items-end gap-2">
                        <div>
                            <div class="small fw-semibold text-dark">Tempat, tanggal dan waktu</div>
                            <div class="small text-secondary mt-1">
                                {{ $game->lapangan }} • {{ $waktu }}
                            </div>
                        </div>

                        @if ($isOperator)
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-success px-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditJadwal{{ $game->Id_game }}">
                                    Edit Jadwal
                                </button>
                                <form method="POST" action="{{ route('jadwal.destroy', $game) }}"
                                      onsubmit="return confirm('Hapus jadwal pertandingan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if ($isOperator)
            <div class="modal fade" id="modalEditJadwal{{ $game->Id_game }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <form method="POST" action="{{ route('jadwal.update', $game) }}" class="modal-content">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Jadwal ({{ $a->Nama_tim ?? 'TBD' }} vs {{ $b->Nama_tim ?? 'TBD' }})</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Ronde</label>
                                <select name="Ronde" class="form-select" required>
                                    <option value="1" {{ (int) $game->Ronde === 1 ? 'selected' : '' }}>Ronde 1 (Perempat Final)</option>
                                    <option value="2" {{ (int) $game->Ronde === 2 ? 'selected' : '' }}>Ronde 2 (Semi Final)</option>
                                    <option value="3" {{ (int) $game->Ronde === 3 ? 'selected' : '' }}>Ronde 3 (Final)</option>
                                </select>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label">Tim A</label>
                                    <select name="tim_a" class="form-select">
                                        <option value="">-- TBD --</option>
                                        @foreach ($tims as $t)
                                            <option value="{{ $t->id_tim }}" {{ ($a && $a->id_tim == $t->id_tim) ? 'selected' : '' }}>{{ $t->Nama_tim }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Tim B</label>
                                    <select name="tim_b" class="form-select">
                                        <option value="">-- TBD --</option>
                                        @foreach ($tims as $t)
                                            <option value="{{ $t->id_tim }}" {{ ($b && $b->id_tim == $t->id_tim) ? 'selected' : '' }}>{{ $t->Nama_tim }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tempat / Lapangan</label>
                                <input type="text" name="lapangan" value="{{ $game->lapangan }}" class="form-control" maxlength="30" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="tanggal" value="{{ $dt->format('Y-m-d') }}" class="form-control" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Jam</label>
                                    <input type="time" name="jam" value="{{ $dt->format('H:i') }}" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">Simpan Jadwal</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @empty
        <div class="col-12">
            <div class="card kartu p-4 text-center text-muted">Belum ada jadwal pertandingan.</div>
        </div>
    @endforelse
</div>

{{-- Untuk User (view-only): tampilkan juga ringkasan bagan di menu Jadwal Pertandingan --}}
@guest
    @if ($rondes->isNotEmpty())
        <div class="mt-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-semibold mb-0">Bagan Pertandingan</h4>
                <a href="{{ route('bagan') }}" class="btn btn-sm btn-outline-success">Lihat Bagan Penuh</a>
            </div>
            <div class="card kartu p-4">
                <div class="d-flex gap-4 overflow-auto pb-2">
                    @foreach ($rondes as $ronde => $roundGames)
                        <div style="min-width: 240px;">
                            <div class="small fw-bold text-uppercase text-success mb-2">
                                {{ match ((int) $ronde) { 1 => 'Perempat Final', 2 => 'Semi Final', 3 => 'Final', default => 'Ronde ' . $ronde } }}
                            </div>
                            <div class="d-flex flex-column gap-3">
                                @foreach ($roundGames as $rg)
                                    @php
                                        $t1 = $rg->tims->get(0);
                                        $t2 = $rg->tims->get(1);
                                    @endphp
                                    <div class="border rounded-3 p-2 bg-light">
                                        <div class="d-flex justify-content-between py-1 border-bottom">
                                            <span class="fw-medium">{{ $t1->Nama_tim ?? 'TBD' }}</span>
                                            <span class="fw-bold">{{ $t1?->pivot->Skor ?? '-' }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between py-1">
                                            <span class="fw-medium">{{ $t2->Nama_tim ?? 'TBD' }}</span>
                                            <span class="fw-bold">{{ $t2?->pivot->Skor ?? '-' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endguest

@if ($isOperator)
    <div class="modal fade" id="modalTambahJadwal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('jadwal.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jadwal Pertandingan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ronde</label>
                        <select name="Ronde" class="form-select" required>
                            <option value="1">Ronde 1 (Perempat Final)</option>
                            <option value="2">Ronde 2 (Semi Final)</option>
                            <option value="3">Ronde 3 (Final)</option>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Tim A (Opsional)</label>
                            <select name="tim_a" class="form-select">
                                <option value="">-- TBD --</option>
                                @foreach ($tims as $t)
                                    <option value="{{ $t->id_tim }}">{{ $t->Nama_tim }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Tim B (Opsional)</label>
                            <select name="tim_b" class="form-select">
                                <option value="">-- TBD --</option>
                                @foreach ($tims as $t)
                                    <option value="{{ $t->id_tim }}">{{ $t->Nama_tim }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tempat / Lapangan</label>
                        <input type="text" name="lapangan" class="form-control" maxlength="30" placeholder="Contoh: Stadion Merdeka" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Jam</label>
                            <input type="time" name="jam" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Tambah</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection