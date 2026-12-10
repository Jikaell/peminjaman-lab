@extends('layouts.app')
@section('title', 'Pengembalian')
@section('content')
<h4 class="mb-4"><i class="bi bi-box-arrow-up"></i> Pengembalian Alat</h4>
<p class="text-muted">Peminjaman: <code>{{ $peminjaman->kode }}</code> — Peminjam: {{ $peminjaman->user->name }}</p>

<form action="{{ route('peminjaman.kembalikan', $peminjaman->id) }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-header">Detail Pengembalian</div>
        <div class="card-body p-0">
            <table class="table">
                <thead>
                    <tr>
                        <th>Alat</th>
                        <th class="text-center">Dipinjam</th>
                        <th class="text-center">Kembali</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman->details as $pd)
                    <tr>
                        <td>{{ $pd->alat->nama }} <code class="text-muted">{{ $pd->alat->kode }}</code></td>
                        <td class="text-center">{{ $pd->jumlah }}</td>
                        <td class="text-center">
                            <input type="number" name="details[{{ $pd->alat_id }}][jumlah_kembali]"
                                   class="form-control text-center" min="0" max="{{ $pd->jumlah }}"
                                   value="{{ $pd->jumlah }}" required style="width: 80px; margin: 0 auto;">
                        </td>
                        <td>
                            <select name="details[{{ $pd->alat_id }}][kondisi_kembali]" class="form-select" required>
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
        <div class="card-footer text-end">
            <a href="{{ route('peminjaman.show', $peminjaman->id) }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-box-arrow-up"></i> Proses Pengembalian
            </button>
        </div>
    </div>
</form>
@endsection
