@extends('layouts.app')
@section('title', 'Bagan Pertandingan - Rangga Wayang Cup')

@push('styles')
<style>
    .bracket-stage {
        position: relative;
        overflow-x: auto;
        padding: 1rem .5rem 1.5rem;
    }
    .bracket-grid {
        position: relative;
        display: inline-flex;
        gap: 3.25rem;
        align-items: stretch;
        min-width: 100%;
    }
    .bracket-lines {
        position: absolute;
        inset: 0;
        pointer-events: none;
        z-index: 1;
    }
    .bracket-col {
        position: relative;
        z-index: 2;
        min-width: 245px;
        display: flex;
        flex-direction: column;
    }
    .bracket-col-title {
        text-align: center;
        font-weight: 700;
        text-transform: uppercase;
        font-size: .78rem;
        letter-spacing: 1px;
        color: #1b5e2f;
        margin-bottom: 1rem;
        padding-bottom: .45rem;
        border-bottom: 2px solid #e2e8f0;
    }
    .bracket-matches {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-around;
        gap: 1.5rem;
    }
    .match-box {
        background: #fff;
        border: 1px solid #d9e2ec;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, .06);
        overflow: hidden;
    }
    .match-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: .55rem .85rem;
        gap: .5rem;
    }
    .match-row + .match-row {
        border-top: 1px solid #eef2f7;
    }
    .score-pill {
        min-width: 40px;
        text-align: center;
        background: #f1f5f9;
        border-radius: 6px;
        padding: .18rem .45rem;
        font-weight: 700;
        font-size: .9rem;
    }
    .winner-col {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .winner-box {
        min-width: 200px;
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 2px solid #1b5e2f;
        border-radius: 14px;
        padding: 1.25rem;
        text-align: center;
        box-shadow: 0 8px 22px rgba(27, 94, 47, .12);
    }
    .team-chip {
        cursor: pointer;
        user-select: none;
    }
    .team-chip-pill {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        background: #f8fafc;
        color: #1f2937;
        border: 1.5px solid #cbd5e1;
        border-radius: 999px;
        padding: .45rem .95rem;
        font-weight: 600;
        font-size: .9rem;
        transition: all .15s ease;
    }
    .team-chip-pill:hover {
        border-color: #1b5e2f;
    }
    .team-chip input:checked + .team-chip-pill {
        background: #1b5e2f;
        color: #fff;
        border-color: #1b5e2f;
        box-shadow: 0 3px 10px rgba(27, 94, 47, .22);
    }
</style>
@endpush

@section('content')
@php
    $user = auth()->user();
    $isOperator = $user && $user->role === 'operator';
    $isManager = $user && $user->role === 'manager';
    $maxRound = $rondes->keys()->max() ?? 0;

    $roundLabel = function (int $ronde) use ($maxRound) {
        if ($maxRound >= 1 && $ronde === $maxRound) {
            return 'Final';
        }
        if ($maxRound >= 2 && $ronde === $maxRound - 1) {
            return 'Semi Final';
        }
        if ($maxRound >= 3 && $ronde === $maxRound - 2) {
            return 'Perempat Final';
        }
        return 'Ronde ' . $ronde;
    };
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fw-semibold mb-0">Bagan Pertandingan</h2>
        <div class="small text-muted">
            @if ($isOperator)
                Pilih tim yang bertanding untuk membuat bagan otomatis (bisa diacak), lalu input skor langsung di bagan.
            @else
                Tampilan bagan sistem gugur turnamen (view only).
            @endif
        </div>
    </div>

    @if ($isOperator)
        <button class="btn btn-outline-success fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahMatchBagan">
            + Tambah Manual
        </button>
    @endif
</div>

@if ($isOperator)
    @php
        $activeTeamIds = $games->flatMap(fn ($g) => $g->tims->pluck('id_tim'))->unique()->all();
    @endphp
    <div class="card kartu mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Buat Bagan Otomatis (Single Elimination)</h5>
                    <div class="small text-muted">Pilih tim yang akan bermain, lalu klik <strong>Buat Bagan</strong> atau <strong>Acak</strong> untuk mengacak posisi tim di bagan.</div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnPilihSemuaTim">
                    Pilih Semua Tim
                </button>
            </div>

            @if ($tims->count() < 2)
                <div class="alert alert-warning mb-0">
                    Minimal harus ada 2 tim di menu <a href="{{ route('tim.index') }}" class="fw-semibold">Daftar Tim</a> untuk membuat bagan.
                </div>
            @else
                <form method="POST" action="{{ route('bagan.generate') }}">
                    @csrf
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach ($tims as $tim)
                            <label class="team-chip">
                                <input type="checkbox" name="tim_ids[]" value="{{ $tim->id_tim }}"
                                       class="d-none tim-checkbox"
                                       {{ in_array($tim->id_tim, $activeTeamIds) ? 'checked' : '' }}>
                                <span class="team-chip-pill">
                                    {{ $tim->Nama_tim }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <div class="row g-2 align-items-end pt-2 border-top">
                        <div class="col-sm-4 col-md-3">
                            <label class="form-label small text-muted mb-1">Lapangan Default</label>
                            <input type="text" name="lapangan" value="Lapangan Utama" maxlength="30" class="form-control form-control-sm">
                        </div>
                        <div class="col-sm-4 col-md-3">
                            <label class="form-label small text-muted mb-1">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" value="{{ now()->addDay()->format('Y-m-d') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-sm-12 col-md-6 d-flex flex-wrap justify-content-md-end gap-2 mt-2 mt-md-0">
                            <button type="submit" name="acak" value="1" class="btn btn-dark fw-semibold">
                                Acak
                            </button>
                            <button type="submit" name="acak" value="0" class="btn btn-success fw-semibold">
                                Buat Bagan
                            </button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endif

<div class="card kartu p-4">
    @if ($rondes->isEmpty())
        <p class="text-muted text-center my-4 mb-0">
            Belum ada bagan pertandingan.
            @if ($isOperator)
                Pilih tim di atas untuk membuat bagan secara otomatis.
            @endif
        </p>
    @else
        <div class="bracket-stage">
            <div class="bracket-grid" id="bracketGrid">
                <svg class="bracket-lines" id="bracketLines"></svg>

                @foreach ($rondes as $ronde => $roundGames)
                    @php
                        $rondeLabel = $roundLabel((int) $ronde);
                    @endphp
                    <div class="bracket-col" data-round="{{ $ronde }}">
                        <div class="bracket-col-title">{{ $rondeLabel }}</div>

                        <div class="bracket-matches">
                            @foreach ($roundGames as $idx => $game)
                                @php
                                    $a = $game->tims->get(0);
                                    $b = $game->tims->get(1);
                                @endphp
                                <div class="match-box" data-round="{{ $ronde }}" data-index="{{ $idx }}">
                                    <div class="px-3 py-1 bg-light border-bottom d-flex justify-content-between align-items-center">
                                        <span class="small text-muted">{{ $game->lapangan }}</span>
                                        <span class="small text-muted">Score</span>
                                    </div>

                                    <div class="match-row">
                                        <span class="d-flex align-items-center gap-2 fw-semibold {{ !$a ? 'text-muted fst-italic' : '' }}">
                                            @if ($a?->logo_url)
                                                <img src="{{ $a->logo_url }}" alt="{{ $a->Nama_tim }}" class="rounded object-fit-contain" style="width: 22px; height: 22px;">
                                            @endif
                                            {{ $a->Nama_tim ?? 'TBD' }}
                                        </span>
                                        <span class="score-pill">
                                            {{ $a?->pivot->Skor ?? '-' }}
                                            @if ($a && $a->pivot->Penalti !== null)
                                                <small class="text-muted">({{ $a->pivot->Penalti }})</small>
                                            @endif
                                        </span>
                                    </div>

                                    <div class="match-row">
                                        <span class="d-flex align-items-center gap-2 fw-semibold {{ !$b ? 'text-muted fst-italic' : '' }}">
                                            @if ($b?->logo_url)
                                                <img src="{{ $b->logo_url }}" alt="{{ $b->Nama_tim }}" class="rounded object-fit-contain" style="width: 22px; height: 22px;">
                                            @endif
                                            {{ $b->Nama_tim ?? 'TBD' }}
                                        </span>
                                        <span class="score-pill">
                                            {{ $b?->pivot->Skor ?? '-' }}
                                            @if ($b && $b->pivot->Penalti !== null)
                                                <small class="text-muted">({{ $b->pivot->Penalti }})</small>
                                            @endif
                                        </span>
                                    </div>

                                    @if ($isOperator)
                                        <div class="px-2 py-2 bg-light border-top d-flex gap-1">
                                            @if ($a && $b)
                                                <button type="button" class="btn btn-sm btn-success flex-grow-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalSkor{{ $game->Id_game }}">
                                                    {{ ($a->pivot->Skor !== null) ? 'Edit Skor' : 'Input Skor' }}
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditMatchBagan{{ $game->Id_game }}">
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('jadwal.destroy', $game) }}"
                                                  onsubmit="return confirm('Hapus pertandingan ini dari bagan?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="winner-col">
                    <div class="winner-box" id="winnerBox">
                        <div class="small text-uppercase text-muted fw-semibold" style="letter-spacing: 1px;">Winner</div>
                        <div class="fs-5 fw-bold text-success mt-2">
                            {{ $winner ?? 'Menunggu Juara' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Khusus Manajemen: tampilkan juga jadwal match (view only) di menu Bagan --}}
@if ($isManager)
    <div class="mt-5">
        <h4 class="fw-semibold mb-3">Jadwal Match (View Only)</h4>
        <div class="row g-3">
            @forelse ($games as $game)
                @php
                    $a = $game->tims->get(0);
                    $b = $game->tims->get(1);
                    $waktu = \Carbon\Carbon::parse($game->Jadwal)->locale('id')->translatedFormat('l, j M Y • H:i') . ' WIB';
                @endphp
                <div class="col-md-6">
                    <div class="card kartu h-100">
                        <div class="card-body p-3">
                            <div class="fw-bold fs-5 mb-1">
                                {{ $a->Nama_tim ?? 'TBD' }} vs {{ $b->Nama_tim ?? 'TBD' }}
                            </div>
                            <div class="small text-muted">
                                {{ $game->lapangan }} • {{ $waktu }}
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-muted">Belum ada jadwal pertandingan.</div>
            @endforelse
        </div>
    </div>
@endif

@if ($isOperator)
    @foreach ($games as $game)
        @php
            $a = $game->tims->get(0);
            $b = $game->tims->get(1);
            $dtBagan = \Carbon\Carbon::parse($game->Jadwal);
            $rondeLabel = $roundLabel((int) $game->Ronde);
        @endphp

        @if ($a && $b)
            @php
                $isDrawInit = $a->pivot->Skor !== null && $b->pivot->Skor !== null && (int) $a->pivot->Skor === (int) $b->pivot->Skor;
            @endphp
            <div class="modal fade modal-skor" id="modalSkor{{ $game->Id_game }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <form method="POST" action="{{ route('bagan.skor', $game) }}" class="modal-content">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Input Skor — {{ $rondeLabel }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-semibold">{{ $a->Nama_tim }}</label>
                                    <input type="number" name="skor_a" min="0" max="99"
                                           value="{{ $a->pivot->Skor ?? 0 }}"
                                           class="form-control input-skor-a" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold">{{ $b->Nama_tim }}</label>
                                    <input type="number" name="skor_b" min="0" max="99"
                                           value="{{ $b->pivot->Skor ?? 0 }}"
                                           class="form-control input-skor-b" required>
                                </div>
                            </div>
                            <div class="border-top pt-3 box-penalti {{ $isDrawInit ? '' : 'd-none' }}">
                                <div class="small text-muted mb-2">Skor seri — masukkan skor adu penalti:</div>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <input type="number" name="penalti_a" min="0" max="99"
                                               value="{{ $a->pivot->Penalti }}"
                                               placeholder="Penalti {{ $a->Nama_tim }}"
                                               class="form-control form-control-sm input-penalti"
                                               {{ $isDrawInit ? 'required' : '' }}>
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="penalti_b" min="0" max="99"
                                               value="{{ $b->pivot->Penalti }}"
                                               placeholder="Penalti {{ $b->Nama_tim }}"
                                               class="form-control form-control-sm input-penalti"
                                               {{ $isDrawInit ? 'required' : '' }}>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">Simpan Skor</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="modal fade" id="modalEditMatchBagan{{ $game->Id_game }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('jadwal.update', $game) }}" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Pertandingan Bagan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Ronde</label>
                            <select name="Ronde" class="form-select" required>
                                @for ($rOpt = 1; $rOpt <= max(4, $maxRound); $rOpt++)
                                    <option value="{{ $rOpt }}" {{ (int) $game->Ronde === $rOpt ? 'selected' : '' }}>
                                        Ronde {{ $rOpt }}
                                    </option>
                                @endfor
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
                                <input type="date" name="tanggal" value="{{ $dtBagan->format('Y-m-d') }}" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Jam</label>
                                <input type="time" name="jam" value="{{ $dtBagan->format('H:i') }}" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <div class="modal fade" id="modalTambahMatchBagan" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('jadwal.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pertandingan Manual</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ronde</label>
                        <select name="Ronde" class="form-select" required>
                            <option value="1">Ronde 1</option>
                            <option value="2">Ronde 2</option>
                            <option value="3">Ronde 3</option>
                            <option value="4">Ronde 4</option>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnAll = document.getElementById('btnPilihSemuaTim');
    if (btnAll) {
        btnAll.addEventListener('click', function () {
            const boxes = document.querySelectorAll('.tim-checkbox');
            const allChecked = Array.from(boxes).every(cb => cb.checked);
            boxes.forEach(cb => cb.checked = !allChecked);
            btnAll.textContent = allChecked ? 'Pilih Semua Tim' : 'Batal Pilih Semua';
        });
    }

    function drawBracketLines() {
        const grid = document.getElementById('bracketGrid');
        const svg = document.getElementById('bracketLines');
        if (!grid || !svg) return;

        const gridRect = grid.getBoundingClientRect();
        svg.setAttribute('width', grid.scrollWidth);
        svg.setAttribute('height', grid.scrollHeight);
        svg.innerHTML = '';

        const cols = Array.from(grid.querySelectorAll('.bracket-col'));
        for (let c = 0; c < cols.length - 1; c++) {
            const currMatches = Array.from(cols[c].querySelectorAll('.match-box'));
            const nextMatches = Array.from(cols[c + 1].querySelectorAll('.match-box'));

            currMatches.forEach((box, idx) => {
                const target = nextMatches[Math.floor(idx / 2)];
                if (!target) return;

                const r1 = box.getBoundingClientRect();
                const r2 = target.getBoundingClientRect();

                const x1 = r1.right - gridRect.left;
                const y1 = r1.top + r1.height / 2 - gridRect.top;
                const x2 = r2.left - gridRect.left;
                const y2 = r2.top + r2.height / 2 - gridRect.top;
                const xm = (x1 + x2) / 2;

                const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                path.setAttribute('d', `M ${x1} ${y1} H ${xm} V ${y2} H ${x2}`);
                path.setAttribute('fill', 'none');
                path.setAttribute('stroke', '#1b5e2f');
                path.setAttribute('stroke-width', '2');
                path.setAttribute('stroke-opacity', '0.45');
                svg.appendChild(path);
            });
        }

        const lastCol = cols[cols.length - 1];
        const finalBox = lastCol ? lastCol.querySelector('.match-box') : null;
        const winnerBox = document.getElementById('winnerBox');
        if (finalBox && winnerBox) {
            const r1 = finalBox.getBoundingClientRect();
            const r2 = winnerBox.getBoundingClientRect();
            const x1 = r1.right - gridRect.left;
            const y1 = r1.top + r1.height / 2 - gridRect.top;
            const x2 = r2.left - gridRect.left;
            const y2 = r2.top + r2.height / 2 - gridRect.top;

            const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            path.setAttribute('d', `M ${x1} ${y1} H ${x2}`);
            path.setAttribute('fill', 'none');
            path.setAttribute('stroke', '#1b5e2f');
            path.setAttribute('stroke-width', '2.5');
            path.setAttribute('stroke-opacity', '0.6');
            svg.appendChild(path);
        }
    }

    drawBracketLines();
    window.addEventListener('resize', drawBracketLines);

    document.querySelectorAll('.modal-skor').forEach(modal => {
        const skorA = modal.querySelector('.input-skor-a');
        const skorB = modal.querySelector('.input-skor-b');
        const boxPenalti = modal.querySelector('.box-penalti');
        const penaltiInputs = modal.querySelectorAll('.input-penalti');

        const togglePenalty = () => {
            const valA = skorA.value.trim();
            const valB = skorB.value.trim();
            const isDraw = valA !== '' && valB !== '' && Number(valA) === Number(valB);

            boxPenalti.classList.toggle('d-none', !isDraw);
            penaltiInputs.forEach(input => {
                input.required = isDraw;
                if (!isDraw) {
                    input.value = '';
                }
            });
        };

        skorA.addEventListener('input', togglePenalty);
        skorB.addEventListener('input', togglePenalty);
        modal.addEventListener('show.bs.modal', togglePenalty);
    });
});
</script>
@endpush