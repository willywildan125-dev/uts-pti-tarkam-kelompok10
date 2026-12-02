@extends('layouts.app')
@section('title', 'Kelola Role - Rangga Wayang Cup')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fw-semibold mb-0">Manajemen Role &amp; Tim</h2>
        <div class="small text-muted">Pilih role dan tetapkan tim untuk akun Manajemen Tim.</div>
    </div>

    <button class="btn btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahAkun">
        + Buat Akun Manual
    </button>
</div>

<div class="card kartu">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama User</th>
                        <th>Email</th>
                        <th style="width: 170px;">Role</th>
                        <th style="width: 220px;">Tim (Khusus Manajemen)</th>
                        <th style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td class="fw-semibold">{{ $u->Nama_user }}</td>
                            <td class="text-muted">{{ $u->email }}</td>
                            <td colspan="3">
                                <div class="d-flex gap-2 align-items-center">
                                    <form method="POST" action="{{ route('role.update', $u) }}" class="row g-2 align-items-center flex-grow-1">
                                        @csrf
                                        @method('PUT')
                                        <div class="col-md-4">
                                            <select name="role" class="form-select form-select-sm">
                                                <option value="manager" {{ $u->role === 'manager' ? 'selected' : '' }}>Manajemen Tim</option>
                                                <option value="operator" {{ $u->role === 'operator' ? 'selected' : '' }}>Operator</option>
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <select name="Id_tim" class="form-select form-select-sm">
                                                <option value="">-- Belum Pilih Tim --</option>
                                                @foreach ($tims as $tim)
                                                    <option value="{{ $tim->id_tim }}" {{ $u->Id_tim == $tim->id_tim ? 'selected' : '' }}>
                                                        {{ $tim->Nama_tim }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="submit" class="btn btn-sm btn-success w-100">Simpan</button>
                                        </div>
                                    </form>

                                    <button type="button" class="btn btn-sm btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditAkun{{ $u->Id_user }}">
                                        Edit
                                    </button>

                                    @if ($u->Id_user !== auth()->id())
                                        <form method="POST" action="{{ route('role.destroy', $u) }}"
                                              onsubmit="return confirm('Hapus akun {{ $u->Nama_user }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEditAkun{{ $u->Id_user }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <form method="POST" action="{{ route('role.update', $u) }}" class="modal-content">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Akun — {{ $u->Nama_user }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nama User</label>
                                            <input type="text" name="Nama_user" value="{{ $u->Nama_user }}" class="form-control" maxlength="30" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" value="{{ $u->email }}" class="form-control" maxlength="30" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Password Baru (opsional)</label>
                                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Role</label>
                                            <select name="role" class="form-select" required>
                                                <option value="manager" {{ $u->role === 'manager' ? 'selected' : '' }}>Manajemen Tim</option>
                                                <option value="operator" {{ $u->role === 'operator' ? 'selected' : '' }}>Operator</option>
                                            </select>
                                        </div>
                                        <div class="mb-0">
                                            <label class="form-label">Tim (jika Manajemen Tim)</label>
                                            <select name="Id_tim" class="form-select">
                                                <option value="">-- Belum Pilih Tim --</option>
                                                @foreach ($tims as $tim)
                                                    <option value="{{ $tim->id_tim }}" {{ $u->Id_tim == $tim->id_tim ? 'selected' : '' }}>
                                                        {{ $tim->Nama_tim }}
                                                    </option>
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
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahAkun" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('role.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Buat Akun Login Manual</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama User</label>
                    <input type="text" name="Nama_user" class="form-control" maxlength="30" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" maxlength="30" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="manager">Manajemen Tim</option>
                        <option value="operator">Operator</option>
                    </select>
                </div>
                <div class="mb-0">
                    <label class="form-label">Tim (jika Manajemen Tim)</label>
                    <select name="Id_tim" class="form-select">
                        <option value="">-- Belum Pilih Tim --</option>
                        @foreach ($tims as $tim)
                            <option value="{{ $tim->id_tim }}">{{ $tim->Nama_tim }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">Buat Akun</button>
            </div>
        </form>
    </div>
</div>
@endsection