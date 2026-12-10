@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Detail Peminjaman</h1>
        <p class="page-subtitle">
            <span class="code">{{ $peminjaman->kode }}</span>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="status-badge {{ $peminjaman->status }}" style="font-size: 0.85rem; padding: 0.5rem 1rem;">
            <span class="dot" style="width:9px; height:9px;"></span>
            {{ ucfirst($peminjaman->status) }}
        </span>
        <a href="{{ route('peminjaman.index') }}" class="action-btn" style="margin-left: 0.5rem;">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Main column -->
    <div class="col-lg-8">
        <!-- Info card -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle me-2" style="color: var(--accent);"></i>
                Informasi Peminjaman
            </div>
            <dl class="detail-list mb-0">
                <dt>Peminjam</dt>
                <dd>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:28px;height:28px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;color:#fff;font-size:0.75rem;font-weight:700;">
                            {{ strtoupper(substr($peminjaman->user->name ?? '?', 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:0.875rem;">{{ $peminjaman->user->name ?? '-' }}</div>
                            <div style="font-size:0.78rem;color:var(--text-secondary);">{{ $peminjaman->user->email ?? '-' }}</div>
                        </div>
                    </div>
                </dd>

                <dt>Lab</dt>
                <dd>
                    {{ $peminjaman->lab->nama ?? '-' }}
                    <span style="color:var(--text-secondary);font-size:0.82rem;">({{ $peminjaman->lab->lokasi ?? '-' }})</span>
                </dd>

                <dt>Tanggal Pinjam</dt>
                <dd>
                    <i class="bi bi-calendar-event me-1" style="color:var(--text-secondary);"></i>
                    {{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('d F Y') }}
                    @if($peminjaman->jam_mulai && $peminjaman->jam_selesai)
                        <span style="color:var(--text-secondary);font-size:0.82rem;">
                            · {{ $peminjaman->jam_mulai }} – {{ $peminjaman->jam_selesai }}
                        </span>
                    @endif
                </dd>

                <dt>Tanggal Kembali</dt>
                <dd>
                    <i class="bi bi-calendar-check me-1" style="color:var(--text-secondary);"></i>
                    {{ \Carbon\Carbon::parse($peminjaman->tgl_kembali)->format('d F Y') }}
                    @if($peminjaman->tgl_kembali_aktual)
                        <span style="color:var(--text-secondary);font-size:0.82rem;">
                            · Dikembalikan: {{ \Carbon\Carbon::parse($peminjaman->tgl_kembali_aktual)->format('d F Y') }}
                        </span>
                    @endif
                </dd>

                <dt>Tujuan</dt>
                <dd>{{ $peminjaman->tujuan ?? '-' }}</dd>

                @if($peminjaman->alasan_tolak)
                <dt>Alasan Tolak</dt>
                <dd class="text-danger" style="font-weight:500;">{{ $peminjaman->alasan_tolak }}</dd>
                @endif

                @if($peminjaman->disetujuioleh)
                <dt>Disetujui Oleh</dt>
                <dd>{{ $peminjaman->disetujuioleh->name ?? '-' }}</dd>
                @endif

                @if($peminjaman->kondisi_kembali)
                <dt>Kondisi Kembali</dt>
                <dd>{{ $peminjaman->kondisi_kembali }}</dd>
                @endif
            </dl>
        </div>

        <!-- Alat card -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-box me-2" style="color: var(--accent);"></i>
                Alat yang Dipinjam
            </div>
            <div class="card-body p-0">
                @if(count($peminjaman->details) > 0)
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Alat</th>
                                <th>Kode</th>
                                <th>Kategori</th>
                                <th class="text-end">Jumlah</th>
                                @if($peminjaman->kondisi_kembali)
                                <th class="text-end">Kondisi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjaman->details as $d)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:32px;height:32px;background:var(--accent-light);border-radius:7px;display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:0.9rem;flex-shrink:0;">
                                            <i class="bi bi-cpu"></i>
                                        </div>
                                        <span style="font-weight:500;">{{ $d->alat->nama ?? '-' }}</span>
                                    </div>
                                </td>
                                <td><span class="code">{{ $d->alat->kode ?? '-' }}</span></td>
                                <td style="color:var(--text-secondary);">{{ $d->alat->kategori->nama ?? '-' }}</td>
                                <td class="text-end" style="font-weight:600;">{{ $d->jumlah }}</td>
                                @if($d->kondisi_kembali)
                                <td class="text-end">
                                    <span class="badge @if($d->kondisi_kembali==='baik') bg-success-soft @elseif($d->kondisi_kembali==='rusak') bg-danger-soft @else bg-secondary-soft @endif"
                                          style="background:#f1f5f9;color:#475569;padding:0.25rem 0.5rem;border-radius:5px;font-size:0.75rem;font-weight:600;">
                                        {{ ucfirst($d->kondisi_kembali) }}
                                    </span>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr><td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-state-title">Belum ada alat</div>
                                </div>
                            </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Action column -->
    <div class="col-lg-4">
        @if(auth()->user()->isLaboran())
        @if($peminjaman->status === 'pending')
        <div class="card mb-4" id="approve">
            <div class="card-header">
                <i class="bi bi-check-circle me-2" style="color: var(--accent);"></i>
                Proses Peminjaman
            </div>
            <div class="card-body">
                <p style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:1rem;">
                    Pilih tindakan untuk peminjaman <span class="code">{{ $peminjaman->kode }}</span>.
                </p>
                <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
                    @csrf
                    <div class="d-flex gap-2 mb-3">
                        <button type="submit" name="status" value="disetujui" class="btn btn-success flex-fill" style="border-radius:8px;font-weight:600;padding:0.65rem;">
                            <i class="bi bi-check-lg me-1"></i> Setujui
                        </button>
                        <button type="submit" name="status" value="ditolak" class="btn btn-danger flex-fill" style="border-radius:8px;font-weight:600;padding:0.65rem;" id="btnTolak">
                            <i class="bi bi-x-lg me-1"></i> Tolak
                        </button>
                    </div>
                    <div class="d-none" id="alasanBox">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="alasan_tolak" class="form-control" rows="3" placeholder="Jelaskan alasan penolakan..." style="border-radius:8px;" required></textarea>
                    </div>
                </form>
            </div>
        </div>
        @endif

        @if($peminjaman->status === 'disetujui')
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-box-arrow-down me-2" style="color: var(--accent);"></i>
                Serah Terima
            </div>
            <div class="card-body">
                <p style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:1rem;">
                    Alat siap diserahkan. Stok akan berkurang otomatis setelah serah terima.
                </p>
                <form action="{{ route('peminjaman.serah-terima', $peminjaman->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary w-100" style="border-radius:8px;font-weight:600;padding:0.7rem;"
                            onclick="return confirm('Serah terima alat? Stok akan berkurang.');">
                        <i class="bi bi-box-arrow-down me-2"></i> Proses Serah Terima
                    </button>
                </form>
            </div>
        </div>
        @endif

        @if(in_array($peminjaman->status, ['dipinjam', 'terlambat']))
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-box-arrow-up me-2" style="color: var(--accent);"></i>
                Pengembalian
            </div>
            <div class="card-body">
                <p style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:1rem;">
                    Catat jumlah dan kondisi alat yang dikembalikan.
                </p>
                <a href="{{ route('peminjaman.kembali', $peminjaman->id) }}" class="btn btn-warning w-100" style="border-radius:8px;font-weight:600;padding:0.7rem;">
                    <i class="bi bi-box-arrow-up me-2"></i> Proses Pengembalian
                </a>
            </div>
        </div>
        @endif
        @endif

        @if($peminjaman->status === 'pending' && auth()->user()->role === 'peminjam')
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-x-circle me-2" style="color: var(--accent);"></i>
                Batalkan
            </div>
            <div class="card-body">
                <p style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:1rem;">
                    Batalkan peminjaman ini. Hanya dapat dilakukan sebelum serah terima.
                </p>
                <form action="{{ route('peminjaman.batalkan', $peminjaman->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100" style="border-radius:8px;font-weight:600;padding:0.7rem;"
                            onclick="return confirm('Batalkan peminjaman ini?');">
                        <i class="bi bi-x-circle me-2"></i> Batalkan Peminjaman
                    </button>
                </form>
            </div>
        </div>
        @endif

        <!-- Status log -->
        @if($peminjaman->statusLog->count() > 0)
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history me-2" style="color: var(--accent);"></i>
                Riwayat Status
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:0;">
                    @foreach($peminjaman->statusLog as $log)
                    <div class="d-flex gap-3" style="padding:0.75rem 0; {{ !$loop->last ? 'border-bottom:1px solid var(--border);' : '' }}">
                        <div style="width:32px;height:32px;border-radius:50%;background:var(--accent-light);color:var(--accent);display:flex;align-items:center;justify-content:center;font-size:0.8rem;flex-shrink:0;">
                            <i class="bi @if($log->status_sebelum === null) 'bi-plus-circle' @elseif($log->status_sesudah === 'pending') 'bi-hourglass-split' @elseif($log->status_sesudah === 'disetujui') 'bi-check-circle' @elseif($log->status_sesudah === 'ditolak') 'bi-x-circle' @elseif($log->status_sesudah === 'dipinjam') 'bi-box-arrow-down' @elseif($log->status_sesudah === 'selesai') 'bi-box-arrow-up' @elseif($log->status_sesudah === 'terlambat') 'bi-exclamation-triangle' @else 'bi-archive' @endif"></i>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:0.85rem;font-weight:600;">
                                @if($log->status_sebelum)
                                    {{ $log->status_sebelum }} →
                                @endif
                                {{ $log->status_sesudah }}
                            </div>
                            @if($log->keterangan)
                            <div style="font-size:0.8rem;color:var(--text-secondary);margin-top:0.15rem;">{{ $log->keterangan }}</div>
                            @endif
                            @if($log->user)
                            <div style="font-size:0.75rem;color:var(--text-secondary);margin-top:0.15rem;">oleh {{ $log->user->name }}</div>
                            @endif
                        </div>
                        <div style="font-size:0.75rem;color:var(--text-secondary);flex-shrink:0;">
                            {{ $log->created_at ? \Carbon\Carbon::parse($log->created_at)->format('d M Y H:i') : '' }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
document.getElementById('btnTolak')?.addEventListener('click', function(e) {
    var alasan = prompt('Masukkan alasan penolakan:');
    if (alasan === null || alasan.trim() === '') {
        e.preventDefault();
        return;
    }
    var textarea = document.querySelector('#approve textarea[name="alasan_tolak"]');
    if (textarea) textarea.value = alasan;
    document.getElementById('alasanBox').classList.remove('d-none');
});
</script>

@endsection
