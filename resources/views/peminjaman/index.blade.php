@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Peminjaman</h1>
        <p class="page-subtitle">Daftar seluruh peminjaman alat praktikum dan ruang lab</p>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary px-4" style="border-radius: 8px; font-weight: 600;">
        <i class="bi bi-plus-lg me-2"></i> Ajukan Peminjaman
    </a>
</div>

@if(auth()->user()->role !== 'peminjam')
<div class="mb-4">
    <div class="filter-pills">
        <a href="{{ route('peminjaman.index') }}" class="filter-pill {{ !request('status') ? 'active' : '' }}">
            Semua
        </a>
        <a href="{{ route('peminjaman.index', ['status' => 'pending']) }}" class="filter-pill {{ request('status') === 'pending' ? 'active' : '' }}">
            <span class="dot" style="background:#f59e0b; width:7px; height:7px; border-radius:50%; display:inline-block;"></span>
            Pending
        </a>
        <a href="{{ route('peminjaman.index', ['status' => 'disetujui']) }}" class="filter-pill {{ request('status') === 'disetujui' ? 'active' : '' }}">
            <span class="dot" style="background:#22c55e; width:7px; height:7px; border-radius:50%; display:inline-block;"></span>
            Disetujui
        </a>
        <a href="{{ route('peminjaman.index', ['status' => 'dipinjam']) }}" class="filter-pill {{ request('status') === 'dipinjam' ? 'active' : '' }}">
            <span class="dot" style="background:#3b82f6; width:7px; height:7px; border-radius:50%; display:inline-block;"></span>
            Dipinjam
        </a>
        <a href="{{ route('peminjaman.index', ['status' => 'terlambat']) }}" class="filter-pill {{ request('status') === 'terlambat' ? 'active' : '' }}">
            <span class="dot" style="background:#ef4444; width:7px; height:7px; border-radius:50%; display:inline-block;"></span>
            Terlambat
        </a>
        <a href="{{ route('peminjaman.index', ['status' => 'selesai']) }}" class="filter-pill {{ request('status') === 'selesai' ? 'active' : '' }}">
            <span class="dot" style="background:#94a3b8; width:7px; height:7px; border-radius:50%; display:inline-block;"></span>
            Selesai
        </a>
    </div>
</div>
@endif

<div class="card">
    <div class="card-body p-0">
        @if($peminjaman->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        @if(auth()->user()->role !== 'peminjam')
                        <th>Peminjam</th>
                        @endif
                        <th>Lab</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $p)
                    <tr>
                        <td><span class="code">{{ $p->kode }}</span></td>
                        @if(auth()->user()->role !== 'peminjam')
                        <td>{{ $p->user->name ?? '-' }}</td>
                        @endif
                        <td>{{ $p->lab->nama ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') }}</td>
                        <td>
                            <span class="status-badge {{ $p->status }}">
                                <span class="dot"></span>{{ $p->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('peminjaman.show', $p->id) }}" class="action-btn me-1">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            @if($p->status === 'pending' && auth()->user()->isLaboran())
                            <a href="{{ route('peminjaman.show', $p->id) }}#approve" class="action-btn success">
                                <i class="bi bi-check-circle"></i> Proses
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="{{ auth()->user()->role !== 'peminjam' ? 7 : 6 }}">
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

<div class="mt-4">
    {{ $peminjaman->links() }}
</div>

@endsection
