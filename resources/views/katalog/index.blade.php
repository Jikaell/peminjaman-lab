@extends('layouts.app')
@section('title', 'Katalog Alat')
@section('content')
<h4 class="mb-4"><i class="bi bi-box-seam"></i> Katalog Alat & Jadwal Lab</h4>

<div class="row mb-4">
    @foreach($labs as $lab)
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-building"></i> {{ $lab->nama }}
                @if(!$lab->aktif)<span class="badge bg-secondary">Nonaktif</span>@endif
            </div>
            <div class="card-body">
                <p class="text-muted mb-1"><i class="bi bi-geo-alt"></i> {{ $lab->lokasi }}</p>
                <p class="mb-2">{{ $lab->deskripsi }}</p>
                <h6 class="text-uppercase text-muted">Jadwal Mendatang</h6>
                @forelse(($jadwal[$lab->id] ?? collect()) as $j)
                    <div class="d-flex justify-content-between text-sm">
                        <span>{{ $j->tanggal->format('d M') }} {{ $j->jam_mulai }} - {{ $j->jam_selesai }}</span>
                        <span class="badge bg-info text-dark">{{ $j->kegiatan }}</span>
                    </div>
                @empty
                    <small class="text-muted">Tidak ada jadwal.</small>
                @endforelse
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-box"></i> Daftar Alat</span>
        <form class="d-flex gap-2" method="GET">
            <select name="lab_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Lab</option>
                @foreach($labs as $lab)
                <option value="{{ $lab->id }}" {{ request('lab_id') == $lab->id ? 'selected' : '' }}>{{ $lab->nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Nama Alat</th>
                    <th>Kode</th>
                    <th>Lab</th>
                    <th>Kategori</th>
                    <th class="text-end">Stok Tersedia</th>
                    <th class="text-end">Stok Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alat as $a)
                <tr>
                    <td>{{ $a->nama }}</td>
                    <td><code>{{ $a->kode }}</code></td>
                    <td>{{ $a->lab->nama ?? '-' }}</td>
                    <td>{{ $a->kategori->nama ?? '-' }}</td>
                    <td class="text-end">{{ $a->stok_tersedia }}</td>
                    <td class="text-end">{{ $a->stok_total }}</td>
                    <td>
                        @if($a->stok_tersedia > 0)
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                        @if($a->stok_rusak > 0)
                            <span class="badge bg-warning text-dark">{{ $a->stok_rusak }} Rusak</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada alat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
