@extends('layouts.app')
@section('title', $tim->Nama_tim . ' - Rangga Wayang Cup')

@section('content')
@php
    $isOperator = auth()->check() && auth()->user()->role === 'operator';
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <a href="{{ route('tim.index') }}" class="text-decoration-none text-success small fw-semibold">&larr; Kembali ke Daftar Tim</a>
        <div class="d-flex align-items-center gap-3 mt-2">
            @if ($tim->logo_url)
                <img src="{{ $tim->logo_url }}" alt="Logo {{ $tim->Nama_tim }}" class="rounded-3 object-fit-contain" style="width: 56px; height: 56px;">
            @endif
            <div>
                <h2 class="fw-bold mb-0">{{ $tim->Nama_tim }}</h2>
                <div class="text-muted small">Asal: {{ $tim->asal }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card kartu">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Daftar Pemain</h5>

                @if ($tim->pemain->isEmpty())
                    <p class="text-muted mb-0">Belum ada pemain terdaftar di tim ini.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pemain</th>
                                    <th>Posisi</th>
                                    <th>Status</th>
                                    <th>Sanksi</th>
                                    @if ($isOperator)
                                        <th style="width: 220px;">Beri Sanksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tim->pemain as $pemain)
                                    <tr>
                                        <td class="fw-bold">{{ $pemain->No_punggung }}</td>
                                        <td class="fw-medium">{{ $pemain->Nama_pemain }}</td>
                                        <td>{{ $pemain->Posisi }}</td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-secondary text-capitalize">
                                                {{ $pemain->Status }}
                                            </span>
                                        </td>
                                        <td>
                                            @include('partials.sanksi-badge', ['pemain' => $pemain])
                                        </td>
                                        @if ($isOperator)
                                            <td>
                                                <form method="POST" action="{{ route('pemain.sanksi', $pemain) }}" class="d-flex flex-wrap gap-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" name="aksi" value="tambah_kuning" class="btn btn-sm btn-warning" title="Tambah 1 Kartu Kuning">+🟨</button>
                                                    <button type="submit" name="aksi" value="tambah_merah" class="btn btn-sm btn-danger" title="Tambah Kartu Merah">+🟥</button>
                                                    @if ($pemain->kartu_kuning > 0)
                                                        <button type="submit" name="aksi" value="kurangi_kuning" class="btn btn-sm btn-outline-warning text-dark" title="Kurangi 1 Kartu Kuning">-🟨</button>
                                                    @endif
                                                    @if ($pemain->kartu_kuning > 0 || $pemain->kartu_merah > 0)
                                                        <button type="submit" name="aksi" value="reset" class="btn btn-sm btn-outline-secondary" title="Hapus Semua Sanksi">Reset</button>
                                                    @endif
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card kartu">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Pelatih &amp; Coaching Staff</h5>

                @if ($tim->staff->isEmpty())
                    <p class="text-muted mb-0">Belum ada data pelatih/staff.</p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($tim->staff as $st)
                            <div class="list-group-item px-0">
                                <div class="fw-semibold">{{ $st->Nama_staff }}</div>
                                <div class="small text-muted">{{ $st->Jabatan }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
