@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h6 class="text-uppercase">Total Peminjaman</h6>
                <h2 class="mb-0">{{ $stats['total_peminjaman'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h6 class="text-uppercase">Menunggu</h6>
                <h2 class="mb-0">{{ $stats['pending'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6 class="text-uppercase">Disetujui</h6>
                <h2 class="mb-0">{{ $stats['disetujui'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h6 class="text-uppercase">Terlambat</h6>
                <h2 class="mb-0">{{ $stats['terlambat'] }}</h2>
            </div>
        </div>
    </div>
</div>

<h5 class="mb-3">Peminjaman Terkini</h5>
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Peminjam</th>
                <th>Lab</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $p)
                <tr>
                    <td><code>{{ $p->kode }}</code></td>
                    <td>{{ $p->user->name ?? '-' }}</td>
                    <td>{{ $p->lab->nama ?? '-' }}</td>
                    <td>{{ $p->tgl_pinjam->format('d M Y') }}</td>
                    <td>
                        @php
                            $statusColors = [
                                'pending' => 'warning', 'disetujui' => 'success',
                                'dipinjam' => 'primary', 'terlambat' => 'danger',
                                'selesai' => 'secondary', 'ditolak' => 'dark', 'dibatalkan' => 'dark'
                            ];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$p->status] ?? 'secondary' }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    <td><a href="{{ route('peminjaman.show', $p->id) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
