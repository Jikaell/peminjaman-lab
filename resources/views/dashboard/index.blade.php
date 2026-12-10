@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Ringkasan aktivitas peminjaman lab dan alat praktikum</p>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i> Ajukan Peminjaman
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-journal-text"></i></div>
            <div>
                <div class="stat-value">{{ $stats['total_peminjaman'] }}</div>
                <div class="stat-label">Total Peminjaman</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon amber"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <div class="stat-value">{{ $stats['pending'] }}</div>
                <div class="stat-label">Menunggu Persetujuan</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
            <div>
                <div class="stat-value">{{ $stats['disetujui'] }}</div>
                <div class="stat-label">Disetujui</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-exclamation-triangle"></i></div>
            <div>
                <div class="stat-value">{{ $stats['terlambat'] }}</div>
                <div class="stat-label">Terlambat</div>
            </div>
        </div>
    </div>
</div>

<!-- Recent peminjaman -->
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span class="d-flex align-items-center gap-2">
            <i class="bi bi-clock-history" style="color: var(--accent);"></i>
            Peminjaman Terkini
        </span>
        <a href="{{ route('peminjaman.index') }}" style="font-size: 0.82rem; font-weight: 600; color: var(--accent); text-decoration: none;">
            Lihat semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="card-body p-0">
        @if($peminjaman->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Peminjam</th>
                        <th>Lab</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $p)
                    <tr>
                        <td><span class="code">{{ $p->kode }}</span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-chip sm">{{ strtoupper(substr($p->user->name ?? '?', 0, 1)) }}</div>
                                <span>{{ $p->user->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td>{{ $p->lab->nama ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}</td>
                        <td>
                            <span class="status-badge {{ $p->status }}">
                                <span class="dot"></span>{{ $p->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('peminjaman.show', $p->id) }}" class="action-btn">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                            <div class="empty-state-title">Belum ada peminjaman</div>
                            <div class="empty-state-desc">Mulai dengan mengajukan peminjaman pertama Anda.</div>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
            <div class="empty-state-title">Belum ada peminjaman</div>
            <div class="empty-state-desc">Mulai dengan mengajukan peminjaman pertama Anda.</div>
        </div>
        @endif
    </div>
</div>

@endsection
