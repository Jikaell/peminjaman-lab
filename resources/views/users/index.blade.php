@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-people"></i> Pengguna</h4>
</div>

<div class="card mb-4">
    <div class="card-header">Tambah Pengguna</div>
    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nims" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="peminjam">Peminjam</option>
                        <option value="laboran">Laboran</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">
                <i class="bi bi-plus"></i> Tambah
            </button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>NIM</th><th>Role</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->nims ?? '-' }}</td>
                    <td><span class="badge bg-info text-dark">{{ $u->role }}</span></td>
                    <td>
                        @if($u->id !== auth()->id())
                        <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Hapus pengguna {{ $u->name }}?')">
                                Hapus
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
