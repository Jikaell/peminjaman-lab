@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')
@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Ajukan Peminjaman</h1>
        <p class="page-subtitle">Lengkapi data peminjaman dan pilih alat yang diperlukan</p>
    </div>
</div>

<form action="{{ route('peminjaman.store') }}" method="POST" id="peminjamanForm">
    @csrf

    <!-- Section 1: Lab & Jadwal -->
    <div class="form-section">
        <div class="form-section-header">
            <i class="bi bi-building"></i>
            <span style="font-weight:600;">Data Lab &amp; Jadwal</span>
        </div>
        <div class="form-section-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lab <span class="text-danger">*</span></label>
                    <select name="lab_id" class="form-select" id="labSelect" required>
                        <option value="">— Pilih Lab —</option>
                        @foreach($labs as $lab)
                        <option value="{{ $lab->id }}">{{ $lab->nama }} · {{ $lab->lokasi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tujuan</label>
                    <input type="text" name="tujuan" class="form-control"
                           placeholder="Contoh: Praktikum Kimia Organik"
                           maxlength="500" value="{{ old('tujuan') }}">
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_pinjam" class="form-control"
                           required min="{{ now()->format('Y-m-d') }}" value="{{ old('tgl_pinjam') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_kembali" class="form-control"
                           required min="{{ now()->format('Y-m-d') }}" value="{{ old('tgl_kembali') }}">
                    <div class="form-text" style="font-size:0.75rem;color:var(--text-secondary);margin-top:0.3rem;">Maks. 7 hari</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai') }}">
                </div>
            </div>
        </div>
    </div>

    <!-- Section 2: Alat -->
    <div class="form-section">
        <div class="form-section-header d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-box"></i>
                <span style="font-weight:600;">Alat yang Dipinjam</span>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm" id="btnAddAlat" style="border-radius:7px;font-weight:600;">
                <i class="bi bi-plus"></i> Tambah Alat
            </button>
        </div>
        <div class="form-section-body">
            <div id="alatRows">
                <div class="alat-row p-2 mb-2" style="border:1px solid var(--border);border-radius:7px;background:#fafbfc;">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label mb-1">Alat <span class="text-danger">*</span></label>
                            <select name="details[0][alat_id]" class="form-select alat-select" required>
                                <option value="">— Pilih Alat —</option>
                                @foreach($alat as $a)
                                <option value="{{ $a->id }}" data-lab="{{ $a->lab_id }}" data-stok="{{ $a->stok_tersedia }}">
                                    {{ $a->nama }} ({{ $a->lab->nama ?? '' }}) · Stok: {{ $a->stok_tersedia }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label mb-1">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="details[0][jumlah]" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-danger btn-sm w-100" style="border-radius:7px;" onclick="removeRow(this)">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Submit -->
    <div class="d-flex gap-2 mb-4">
        <button type="submit" class="btn btn-primary px-4" style="border-radius:8px;font-weight:600;padding:0.75rem 1.75rem;">
            <i class="bi bi-send me-2"></i> Ajukan Peminjaman
        </button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary" style="border-radius:8px;font-weight:500;">
            Batal
        </a>
    </div>
</form>

<script>
@php
    $alatData = $alat->map(fn($a) => ['id' => $a->id, 'nama' => $a->nama, 'lab_id' => $a->lab_id, 'stok' => $a->stok_tersedia, 'lab_nama' => $a->lab->nama ?? '']);
@endphp
var rowCount = 1;
var allAlat = @json($alatData);

function removeRow(btn) {
    var row = btn.closest('.alat-row');
    if (document.querySelectorAll('.alat-row').length <= 1) {
        alert('Minimal 1 alat harus dipilih.');
        return;
    }
    row.remove();
    document.querySelectorAll('.alat-row').forEach(function(r, i) {
        r.querySelectorAll('[name]').forEach(function(el) {
            el.name = el.name.replace(/details\[\d+\]/, 'details[' + i + ']');
        });
    });
}

document.getElementById('btnAddAlat').addEventListener('click', function() {
    var row = document.createElement('div');
    row.className = 'alat-row p-2 mb-2';
    row.style.cssText = 'border:1px solid var(--border);border-radius:7px;background:#fafbfc;';

    var options = ['<option value="">— Pilih Alat —</option>'];
    allAlat.forEach(function(a) {
        options.push('<option value="' + a.id + '" data-lab="' + a.lab_id + '" data-stok="' + a.stok + '">'
            + a.nama + ' (' + a.lab_nama + ') · Stok: ' + a.stok + '</option>');
    });

    row.innerHTML =
        '<div class="row g-2 align-items-end">' +
        '  <div class="col-md-5">' +
        '    <label class="form-label mb-1">Alat <span class="text-danger">*</span></label>' +
        '    <select name="details[' + rowCount + '][alat_id]" class="form-select alat-select" required>' +
        options.join('') +
        '    </select>' +
        '  </div>' +
        '  <div class="col-md-2">' +
        '    <label class="form-label mb-1">Jumlah <span class="text-danger">*</span></label>' +
        '    <input type="number" name="details[' + rowCount + '][jumlah]" class="form-control" min="1" value="1" required>' +
        '  </div>' +
        '  <div class="col-md-2 d-flex align-items-end">' +
        '    <button type="button" class="btn btn-outline-danger btn-sm w-100" style="border-radius:7px;" onclick="removeRow(this)">' +
        '      <i class="bi bi-trash"></i> Hapus' +
        '    </button>' +
        '  </div>' +
        '</div>';

    document.getElementById('alatRows').appendChild(row);
    rowCount++;
    bindLabFilter();
});

document.getElementById('labSelect').addEventListener('change', function() {
    bindLabFilter();
});

function bindLabFilter() {
    var labSelect = document.getElementById('labSelect');
    var labId = labSelect.value;
    document.querySelectorAll('.alat-select').forEach(function(select) {
        Array.from(select.options).forEach(function(opt) {
            if (opt.value === '') { opt.hidden = false; return; }
            var alatData = allAlat.find(function(a) { return String(a.id) === opt.value; });
            opt.hidden = labId ? (alatData ? String(alatData.lab_id) !== labId : false) : false;
        });
        if (select.value) {
            var currentOpt = select.options[select.selectedIndex];
            if (currentOpt && currentOpt.hidden) select.value = '';
        }
    });
}
</script>

@endsection
