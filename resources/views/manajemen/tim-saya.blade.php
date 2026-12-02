@extends('layouts.app')
@section('title', 'Tim Saya - Rangga Wayang Cup')

@section('content')
<div class="mb-4">
    <h2 class="fw-semibold mb-0">Tim Saya</h2>
    <div class="small text-muted">Kelola daftar pemain dan pelatih tim Anda.</div>
</div>

@if (!$tim)
    <div class="card kartu p-5 text-center">
        <h5 class="fw-bold mb-2">Tim Belum Ditetapkan</h5>
        <p class="text-muted mb-0">
            Akun manajemen Anda (<strong>{{ $user->Nama_user }}</strong>) belum dihubungkan ke tim mana pun.
            Silakan hubungi Operator untuk menetapkan tim Anda di menu Role.
        </p>
    </div>
@else
    <div class="row g-4">
        {{-- Kolom Kiri: Info Tim & Coaching Staff --}}
        <div class="col-lg-5 d-flex flex-column gap-4">
            <div class="card kartu">
                <div class="card-body p-4 text-center">
                    @if ($tim->logo_url)
                        <img src="{{ $tim->logo_url }}" alt="Logo {{ $tim->Nama_tim }}"
                             class="rounded-3 object-fit-contain mb-3" style="width: 96px; height: 96px;">
                    @else
                        <div class="small text-uppercase text-muted fw-semibold mb-1" style="letter-spacing: 1px;">Identitas Tim</div>
                    @endif
                    <h3 class="fw-bold text-success mb-1">{{ $tim->Nama_tim }}</h3>
                    <div class="text-muted mb-3">Asal: {{ $tim->asal }}</div>
                    <div class="d-flex justify-content-center gap-3">
                        <span class="badge bg-success-subtle text-success px-3 py-2">
                            {{ $tim->pemain->count() }} Pemain
                        </span>
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2">
                            {{ $tim->staff->count() }} Pelatih / Staff
                        </span>
                    </div>
                </div>
            </div>

            <div class="card kartu">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Coaching Staff</h5>
                        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahStaff">
                            + Tambah
                        </button>
                    </div>

                    @if ($tim->staff->isEmpty())
                        <p class="text-muted small mb-0">Belum ada data pelatih atau staff.</p>
                    @else
                        <div class="row g-2">
                            @foreach ($tim->staff as $st)
                                <div class="col-12">
                                    <div class="border rounded-3 p-3 d-flex justify-content-between align-items-center gap-2">
                                        <div>
                                            <div class="small text-muted">{{ $st->Jabatan }}</div>
                                            <div class="fw-semibold">{{ $st->Nama_staff }}</div>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-warning text-dark"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditStaff{{ $st->Id_staff }}">
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('tim-saya.staff.destroy', $st) }}"
                                                  onsubmit="return confirm('Hapus {{ $st->Nama_staff }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="modalEditStaff{{ $st->Id_staff }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="POST" action="{{ route('tim-saya.staff.update', $st) }}" class="modal-content">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Pelatih / Staff</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Nama</label>
                                                    <input type="text" name="Nama_staff" value="{{ $st->Nama_staff }}" class="form-control" maxlength="30" required>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label">Jabatan</label>
                                                    <input type="text" name="Jabatan" value="{{ $st->Jabatan }}" class="form-control" maxlength="30" required>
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
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Daftar Pemain --}}
        <div class="col-lg-7">
            <div class="card kartu h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Daftar Pemain</h5>
                        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalTambahPemain">
                            + Tambah Pemain
                        </button>
                    </div>

                    @if ($tim->pemain->isEmpty())
                        <p class="text-muted small mb-0">Belum ada pemain terdaftar.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No Punggung</th>
                                        <th>Nama Pemain</th>
                                        <th>Posisi</th>
                                        <th>Status</th>
                                        <th>Sanksi</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tim->pemain as $p)
                                        <tr>
                                            <td class="fw-bold">{{ $p->No_punggung }}</td>
                                            <td class="fw-medium">{{ $p->Nama_pemain }}</td>
                                            <td>{{ $p->Posisi }}</td>
                                            <td class="text-capitalize">{{ $p->Status }}</td>
                                            <td>
                                                @include('partials.sanksi-badge', ['pemain' => $p])
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1">
                                                    <button type="button" class="btn btn-sm btn-warning text-dark"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalEditPemain{{ $p->Id_pemain }}">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="{{ route('tim-saya.pemain.destroy', $p) }}"
                                                          onsubmit="return confirm('Hapus pemain {{ $p->Nama_pemain }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Edit Status Pemain (di luar tabel agar layout modal rapi) --}}
    @foreach ($tim->pemain as $p)
        <div class="modal fade" id="modalEditPemain{{ $p->Id_pemain }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('tim-saya.pemain.update', $p) }}" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Status Pemain</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3 p-3 bg-light rounded-3">
                            <div class="fw-bold">{{ $p->Nama_pemain }}</div>
                            <div class="small text-muted">No Punggung {{ $p->No_punggung }} • {{ $p->Posisi }}</div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Status Pemain</label>
                            <select name="Status" class="form-select" required>
                                @foreach (['aktif', 'cedera', 'sakit'] as $stOpt)
                                    <option value="{{ $stOpt }}" {{ $p->Status === $stOpt ? 'selected' : '' }}>{{ ucfirst($stOpt) }}</option>
                                @endforeach
                            </select>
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

    {{-- Modal Tambah Pemain --}}
    <div class="modal fade" id="modalTambahPemain" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('tim-saya.pemain.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pemain</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Pemain</label>
                        <input type="text" name="Nama_pemain" class="form-control" maxlength="30" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">No Punggung</label>
                            <input type="number" name="No_punggung" min="1" max="99" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Posisi</label>
                            <select name="Posisi" class="form-select" required>
                                <option value="Kiper">Kiper</option>
                                <option value="Bek">Bek</option>
                                <option value="Gelandang">Gelandang</option>
                                <option value="Penyerang">Penyerang</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Status</label>
                        <select name="Status" class="form-select" required>
                            <option value="aktif">Aktif</option>
                            <option value="cedera">Cedera</option>
                            <option value="sakit">Sakit</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Tambah Pemain</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Tambah Coaching Staff --}}
    <div class="modal fade" id="modalTambahStaff" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('tim-saya.staff.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pelatih / Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Pelatih / Staff</label>
                        <input type="text" name="Nama_staff" class="form-control" maxlength="30" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Jabatan</label>
                        <input type="text" name="Jabatan" class="form-control" maxlength="30" placeholder="Contoh: Head Coach" required>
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