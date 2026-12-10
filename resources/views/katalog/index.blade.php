@extends('layouts.app')
@section('title', 'Katalog Alat')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Katalog Alat &amp; Jadwal Lab</h1>
        <p class="page-subtitle">Pantau ketersediaan alat dan jadwal pemakaian ruang lab</p>
    </div>
</div>

<!-- Lab cards -->
<div class="row g-3 mb-4">
    @foreach($labs as $lab)
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:32px;height:32px;background:var(--accent-light);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--accent);">
                        <i class="bi bi-building"></i>
                    </div>
                    <span style="font-weight:600;">{{ $lab->nama }}</span>
                </div>
                @if(!$lab->aktif)
                <span class="badge" style="background:#f1f5f9;color:#64748b;padding:0.25rem 0.6rem;border-radius:6px;font-size:0.72rem;font-weight:600;">Nonaktif</span>
                @endif
            </div>
            <div class="card-body">
                <div style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:1rem;">
                    <i class="bi bi-geo-alt me-2"></i>{{ $lab->lokasi }}
                </div>

                <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-secondary);margin-bottom:0.75rem;">
                    Jadwal Mendatang
                </div>
                @if(($jadwal[$lab->id] ?? collect())->count() > 0)
                <div style="display:flex;flex-direction:column;gap:0.5rem;">
                    @foreach(($jadwal[$lab->id] ?? collect()) as $j)
                    <div class="d-flex justify-content-between align-items-center" style="padding:0.5rem 0.65rem;background:#f8fafc;border-radius:8px;font-size:0.82rem;">
                        <div>
                            <i class="bi bi-calendar me-2" style="color:var(--text-secondary);"></i>
                            {{ \Carbon\Carbon::parse($j->tanggal)->format('d M') }}
                            <span style="color:var(--text-secondary);">·</span>
                            {{ $j->jam_mulai }} – {{ $j->jam_selesai }}
                        </div>
                        <span class="badge" style="background:var(--accent-light);color:var(--accent);padding:0.25rem 0.5rem;border-radius:5px;font-size:0.72rem;font-weight:600;">
                            {{ $j->kegiatan }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <div style="font-size:0.82rem;color:var(--text-secondary);">Tidak ada jadwal.</div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Alat table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-box" style="color:var(--accent);"></i>
            <span style="font-weight:600;">Daftar Alat</span>
        </div>
        <form method="GET" class="d-flex gap-2">
            <select name="lab_id" class="form-select form-select-sm" style="border-radius:8px;width:auto;"
                    onchange="this.form.submit()">
                <option value="">Semua Lab</option>
                @foreach($labs as $lab)
                <option value="{{ $lab->id }}" {{ request('lab_id') == $lab->id ? 'selected' : '' }}>{{ $lab->nama }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="card-body p-0">
        @if($alat->count() > 0)
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Alat</th>
                        <th>Kode</th>
                        <th>Lab</th>
                        <th>Kategori</th>
                        <th class="text-end">Tersedia</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alat as $a)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:36px;height:36px;background:var(--accent-light);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:0.9rem;flex-shrink:0;">
                                    <i class="bi bi-cpu"></i>
                                </div>
                                <span style="font-weight:500;">{{ $a->nama }}</span>
                            </div>
                        </td>
                        <td><span class="code">{{ $a->kode }}</span></td>
                        <td style="color:var(--text-secondary);">{{ $a->lab->nama ?? '-' }}</td>
                        <td style="color:var(--text-secondary);">{{ $a->kategori->nama ?? '-' }}</td>
                        <td class="text-end" style="font-weight:700;font-size:1rem;">{{ $a->stok_tersedia }}</td>
                        <td class="text-end" style="color:var(--text-secondary);">{{ $a->stok_total }}</td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                @if($a->stok_tersedia > 0)
                                <span class="badge" style="background:#f0fdf4;color:#15803d;padding:0.25rem 0.5rem;border-radius:5px;font-size:0.72rem;font-weight:600;">
                                    <i class="bi bi-check-circle me-1"></i>Tersedia
                                </span>
                                @else
                                <span class="badge" style="background:#fef2f2;color:#b91c1c;padding:0.25rem 0.5rem;border-radius:5px;font-size:0.72rem;font-weight:600;">
                                    <i class="bi bi-x-circle me-1"></i>Habis
                                </span>
                                @endif
                                @if($a->stok_rusak > 0)
                                <span class="badge" style="background:#fffbeb;color:#b45309;padding:0.25rem 0.5rem;border-radius:5px;font-size:0.72rem;font-weight:600;">
                                    {{ $a->stok_rusak }} Rusak
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7">
                        <div class="empty-state">
                            <div class="empty-state-icon"><i class="bi bi-box-seam"></i></div>
                            <div class="empty-state-title">Belum ada alat</div>
                            <div class="empty-state-desc">Katalog alat masih kosong.</div>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-box-seam"></i></div>
            <div class="empty-state-title">Belum ada alat</div>
            <div class="empty-state-desc">Katalog alat masih kosong.</div>
        </div>
        @endif
    </div>
</div>

@endsection
