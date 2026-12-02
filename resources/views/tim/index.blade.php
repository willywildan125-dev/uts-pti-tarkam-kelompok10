@extends('layouts.app')
@section('title', 'Daftar Tim - Rangga Wayang Cup')

@section('content')
@php
    $isOperator = auth()->check() && auth()->user()->role === 'operator';
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fw-semibold mb-0">Daftar Tim</h2>
        <div class="small text-muted">
            @if ($isOperator)
                Kelola tim peserta dan berikan sanksi pemain.
            @else
                Klik tim untuk melihat daftar pemain dan pelatih.
            @endif
        </div>
    </div>

    @if ($isOperator)
        <button class="btn btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahTim">
            + Tambah Tim
        </button>
    @endif
</div>

<div class="card kartu">
    <div class="card-body p-4">
        <div class="row g-4">
            @forelse ($tims as $tim)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card border h-100 rounded-4 shadow-sm">
                        <div class="card-body d-flex flex-column justify-content-between p-4">
                            <div>
                                @if ($tim->logo_url)
                                    <div class="text-center mb-3">
                                        <img src="{{ $tim->logo_url }}" alt="Logo {{ $tim->Nama_tim }}"
                                             class="rounded-3 object-fit-contain" style="width: 80px; height: 80px;">
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <h5 class="fw-bold mb-0">{{ $tim->Nama_tim }}</h5>
                                    <span class="badge bg-success-subtle text-success rounded-pill">
                                        {{ $tim->pemain->count() }} Pemain
                                    </span>
                                </div>
                                <div class="small text-muted mb-3">Asal: {{ $tim->asal }}</div>

                                @php
                                    $sanksiCount = $tim->pemain->filter(fn ($p) => ($p->kartu_kuning ?? 0) > 0 || ($p->kartu_merah ?? 0) > 0)->count();
                                @endphp
                                @if ($sanksiCount > 0)
                                    <div class="small text-danger fw-medium mb-2">
                                        {{ $sanksiCount }} pemain terkena sanksi
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                                <a href="{{ route('tim.show', $tim) }}" class="btn btn-sm btn-outline-success flex-grow-1">
                                    {{ $isOperator ? 'Pemain & Sanksi' : 'Lihat Pemain' }}
                                </a>

                                @if ($isOperator)
                                    <button type="button" class="btn btn-sm btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditTim{{ $tim->id_tim }}">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('tim.destroy', $tim) }}"
                                          onsubmit="return confirm('Hapus tim {{ $tim->Nama_tim }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                @if ($isOperator)
                    <div class="modal fade" id="modalEditTim{{ $tim->id_tim }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <form method="POST" action="{{ route('tim.update', $tim) }}" enctype="multipart/form-data" class="modal-content">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Tim</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Tim</label>
                                        <input type="text" name="Nama_tim" value="{{ $tim->Nama_tim }}" class="form-control" maxlength="30" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Asal Daerah</label>
                                        <input type="text" name="asal" value="{{ $tim->asal }}" class="form-control" maxlength="30" required>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label">Logo Tim (opsional, max 2MB)</label>
                                        @if ($tim->logo_url)
                                            <div class="mb-2">
                                                <img src="{{ $tim->logo_url }}" alt="Logo {{ $tim->Nama_tim }}" class="rounded border object-fit-contain" style="width: 56px; height: 56px;">
                                            </div>
                                        @endif
                                        <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @empty
                <div class="col-12 text-center py-4 text-muted">Belum ada tim terdaftar.</div>
            @endforelse
        </div>
    </div>
</div>

@if ($isOperator)
    <div class="modal fade" id="modalTambahTim" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('tim.store') }}" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Tim Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Tim</label>
                        <input type="text" name="Nama_tim" class="form-control" maxlength="30" placeholder="Contoh: FC Garuda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Asal Daerah</label>
                        <input type="text" name="asal" class="form-control" maxlength="30" placeholder="Contoh: Jakarta" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Logo Tim (opsional, max 2MB)</label>
                        <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Tambah Tim</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
