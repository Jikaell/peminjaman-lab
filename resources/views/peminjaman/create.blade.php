@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')
@section('content')
<h4 class="mb-4"><i class="bi bi-plus-circle"></i> Ajukan Peminjaman</h4>

<form action="{{ route('peminjaman.store') }}" method="POST">
    @csrf
    <div class="card mb-4">
        <div class="card-header">Data Peminjaman</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lab <span class="text-danger">*</span></label>
                    <select name="lab_id" class="form-select" id="labSelect" required>
                        <option value="">Pilih Lab</option>
                        @foreach($labs as $lab)
                        <option value="{{ $lab->id }}" data-lab="{{ $lab->id }}">{{ $lab->nama }} ({{ $lab->lokasi }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tujuan</label>
                    <input type="text" name="tujuan" class="form-control" placeholder="Contoh: Praktikum Kimia Organik" maxlength="500">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_pinjam" class="form-control" required min="{{ now()->format('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_kembali" class="form-control" required>
                    <small class="text-muted">Maks. 7 hari dari tanggal pinjam</small>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-box"></i> Alat yang Dipinjam</span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddAlat">
                <i class="bi bi-plus"></i> Tambah Alat
            </button>
        </div>
        <div class="card-body p-0">
            <div id="alatRows">
                <div class="row alat-row g-2 align-items-end border-bottom p-2">
                    <div class="col-md-4">
                        <label class="form-label mb-1">Alat</label>
                        <select name="details[0][alat_id]" class="form-select alat-select" required>
                            <option value="">Pilih Alat</option>
                            @foreach($alat as $a)
                            <option value="{{ $a->id }}" data-lab="{{ $a->lab_id }}" data-stok="{{ $a->stok_tersedia }}">
                                {{ $a->nama }} ({{ $a->lab->nama ?? '' }}) — Stok: {{ $a->stok_tersedia }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1">Jumlah</label>
                        <input type="number" name="details[0][jumlah]" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeRow(this)">Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-send"></i> Ajukan Peminjaman
        </button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

<script>
var rowCount = 1;
var allAlat = @json($alat->map(fn($a) => ['id' => $a->id, 'nama' => $a->nama, 'lab_id' => $a->lab_id, 'stok' => $a->stok_tersedia]));

function removeRow(btn) {
    btn.closest('.alat-row').remove();
    rowCount--;
}

document.getElementById('btnAddAlat').addEventListener('click', function() {
    var row = document.createElement('div');
    row.className = 'row alat-row g-2 align-items-end border-bottom p-2';
    row.innerHTML = `
        <div class="col-md-4">
            <label class="form-label mb-1">Alat</label>
            <select name="details[${rowCount}][alat_id]" class="form-select alat-select" required>
                <option value="">Pilih Alat</option>
                @foreach($alat as $a)
                <option value="{{ $a->id }}" data-lab="{{ $a->lab_id }}" data-stok="{{ $a->stok_tersedia }}">
                    {{ $a->nama }} ({{ $a->lab->nama ?? '' }}) — Stok: {{ $a->stok_tersedia }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1">Jumlah</label>
            <input type="number" name="details[${rowCount}][jumlah]" class="form-control" min="1" value="1" required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeRow(this)">Hapus</button>
        </div>
    `;
    document.getElementById('alatRows').appendChild(row);
    rowCount++;
});

// Filter alat berdasarkan lab yang dipilih
document.getElementById('labSelect').addEventListener('change', function() {
    var labId = this.value;
    document.querySelectorAll('.alat-select').forEach(function(select) {
        var currentVal = select.value;
        Array.from(select.options).forEach(function(opt) {
            if (opt.value === '') { opt.hidden = false; return; }
            var alatData = allAlat.find(a => a.id.toString() === opt.value);
            if (!labId) { opt.hidden = false; }
            else { opt.hidden = alatData ? alatData.lab_id.toString() !== labId : false; }
        });
    });
});
</script>
@endsection
