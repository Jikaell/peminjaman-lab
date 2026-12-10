@extends('layouts.app')
@section('title', 'Pengembalian')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Pengembalian Alat</h1>
        <p class="page-subtitle">
            Peminjaman <span class="code">{{ $peminjaman->kode }}</span>
            · Peminjam: {{ $peminjaman->user->name }}
        </p>
    </div>
    <a href="{{ route('peminjaman.show', $peminjaman->id) }}" class="action-btn">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<form action="{{ route('peminjaman.kembalikan', $peminjaman->id) }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-box-arrow-up" style="color: var(--accent);"></i>
            <span style="font-weight:600;">Detail Pengembalian</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Alat</th>
                            <th class="text-center">Dipinjam</th>
                            <th class="text-center">Jumlah Kembali</th>
                            <th>Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjaman->details as $pd)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:36px;height:36px;background:var(--accent-light);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:1rem;flex-shrink:0;">
                                        <i class="bi bi-cpu"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:600;font-size:0.9rem;">{{ $pd->alat->nama }}</div>
                                        <div><span class="code">{{ $pd->alat->kode }}</span></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center" style="font-weight:700;font-size:1.1rem;">{{ $pd->jumlah }}</td>
                            <td class="text-center">
                                <input type="number"
                                       name="details[{{ $pd->alat_id }}][jumlah_kembali]"
                                       class="form-control text-center"
                                       min="0" max="{{ $pd->jumlah }}"
                                       value="{{ $pd->jumlah }}" required
                                       style="width:90px;margin:0 auto;border-radius:8px;">
                            </td>
                            <td>
                                <select name="details[{{ $pd->alat_id }}][kondisi_kembali]" class="form-select" required style="border-radius:8px;">
                                    <option value="baik" selected>Baik</option>
                                    <option value="rusak">Rusak</option>
                                    <option value="hilang">Hilang</option>
                                </select>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end gap-2" style="border-top:1px solid var(--border);padding:1rem 1.25rem;">
            <a href="{{ route('peminjaman.show', $peminjaman->id) }}" class="btn btn-outline-secondary" style="border-radius:8px;font-weight:500;">
                Batal
            </a>
            <button type="submit" class="btn btn-warning" style="border-radius:8px;font-weight:600;padding:0.65rem 1.5rem;">
                <i class="bi bi-box-arrow-up me-2"></i> Proses Pengembalian
            </button>
        </div>
    </div>
</form>

@endsection
