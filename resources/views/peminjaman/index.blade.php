@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-journal-text"></i> Peminjaman</h4>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Ajukan Peminjaman
    </a>
</div>

@if(auth()->user()->role !== 'peminjam')
<div class="mb-3">
    <label class="form-label me-2">Filter status:</label>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-sm {{ request('status') === '' ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
    <a href="{{ route('peminjaman.index', ['status' => 'pending']) }}" class="btn btn-sm {{ request('status') === 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">Pending</a>
    <a href="{{ route('peminjaman.index', ['status' => 'disetujui']) }}" class="btn btn-sm {{ request('status') === 'disetujui' ? 'btn-success' : 'btn-outline-success' }}">Disetujui</a>
    <a href="{{ route('peminjaman.index', ['status' => 'dipinjam']) }}" class="btn btn-sm {{ request('status') === 'dipinjam' ? 'btn-primary' : 'btn-outline-primary' }}">Dipinjam</a>
    <a href="{{ route('peminjaman.index', ['status' => 'terlambat']) }}" class="btn btn-sm {{ request('status') === 'terlambat' ? 'btn-danger' : 'btn-outline-danger' }}">Terlambat</a>
    <a href="{{ route('peminjaman.index', ['status' => 'selesai']) }}" class="btn btn-sm {{ request('status') === 'selesai' ? 'btn-secondary' : 'btn-outline-secondary' }}">Selesai</a>
</div>
@endif

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Kode</th>
                @if(auth()->user()->role !== 'peminjam')
                <th>Peminjam</th>
                @endif
                <th>Lab</th>
                <th>Tanggal Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $p)
                <tr>
                    <td><code>{{ $p->kode }}</code></td>
                    @if(auth()->user()->role !== 'peminjam')
                    <td>{{ $p->user->name ?? '-' }}</td>
                    @endif
                    <td>{{ $p->lab->nama ?? '-' }}</td>
                    <td>{{ $p->tgl_pinjam->format('d M Y') }}</td>
                    <td>{{ $p->tgl_kembali->format('d M Y') }}</td>
                    <td>
                        @php
                            $colors = ['pending'=>'warning','disetujui'=>'success','dipinjam'=>'primary','terlambat'=>'danger','selesai'=>'secondary','ditolak'=>'dark','dibatalkan'=>'dark'];
                        @endphp
                        <span class="badge bg-{{ $colors[$p->status] ?? 'secondary' }}">{{ ucfirst($p->status) }}</span>
                    </td>
                    <td>
                        <a href="{{ route('peminjaman.show', $p->id) }}" class="btn btn-sm btn-outline-primary me-1">Detail</a>
                        @if($p->status === 'pending' && auth()->user()->isLaboran())
                            <a href="{{ route('peminjaman.show', $p->id) }}#approve" class="btn btn-sm btn-outline-success">Proses</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $peminjaman->links() }}
@endsection
