@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Manajemen Pengguna</h1>
        <p class="page-subtitle">Kelola akun pengguna dan peran dalam sistem</p>
    </div>
</div>

<!-- Add user -->
<div class="card mb-4">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-person-plus" style="color: var(--accent);"></i>
        <span style="font-weight:600;">Tambah Pengguna</span>
    </div>
    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Nama <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Nama lengkap">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required placeholder="nama@lab.test">
                </div>
                <div class="col-md-2">
                    <label class="form-label">NIM / NIP</label>
                    <input type="text" name="nims" class="form-control" placeholder="Opsional">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <option value="peminjam">Peminjam</option>
                        <option value="laboran">Laboran</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" required minlength="6" placeholder="Min. 6 karakter">
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary" style="border-radius:8px;font-weight:600;padding:0.6rem 1.5rem;">
                    <i class="bi bi-plus-lg me-2"></i> Tambah Pengguna
                </button>
            </div>
        </form>
    </div>
</div>

<!-- User list -->
<div class="card">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="bi bi-people" style="color: var(--accent);"></i>
        <span style="font-weight:600;">Daftar Pengguna</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>NIM</th>
                        <th>Role</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-chip">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                                <span style="font-weight:500;">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td style="color:var(--text-secondary);">{{ $u->email }}</td>
                        <td>
                            @if($u->nims)
                            <span class="code">{{ $u->nims }}</span>
                            @else
                            <span style="color:var(--text-secondary);">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge" style="
                                background: @if($u->role==='admin') #fef2f2;color:#b91c1c;
                                @elseif($u->role==='laboran') #fffbeb;color:#b45309;
                                @else #f0fdf4;color:#15803d;
                                @endif;
                                padding:0.25rem 0.6rem;border-radius:6px;font-size:0.75rem;font-weight:600;
                                text-transform:capitalize;
                            ">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="text-end">
                            @if($u->id !== auth()->id())
                            <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn danger"
                                        onclick="return confirm('Hapus pengguna {{ $u->name }}?');">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                            @else
                            <span style="font-size:0.78rem;color:var(--text-secondary);">(Anda)</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5">
                        <div class="empty-state">
                            <div class="empty-state-title">Belum ada pengguna</div>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
