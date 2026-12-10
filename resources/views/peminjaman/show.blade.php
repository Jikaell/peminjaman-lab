@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-journal-text"></i> Peminjaman <code>{{ $peminjaman->kode }}</code></span>
                @php
                    $colors = ['pending'=>'warning','disetujui'=>'success','dipinjam'=>'primary','terlambat'=>'danger','selesai'=>'secondary','ditolak'=>'dark','dibatalkan'=>'dark'];
                @endphp
                <span class="badge bg-{{ $colors[$peminjaman->status] ?? 'secondary' }}">{{ ucfirst($peminjaman->status) }}</span>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Peminjam</dt>
                    <dd class="col-sm-9">{{ $peminjaman->user->name ?? '-' }} ({{ $peminjaman->user->email ?? '-' }})</dd>

                    <dt class="col-sm-3">Lab</dt>
                    <dd class="col-sm-9">{{ $peminjaman->lab->nama ?? '-' }} ({{ $peminjaman->lab->lokasi ?? '-' }})</dd>

                    <dt class="col-sm-3">Tanggal Pinjam</dt>
                    <dd class="col-sm-9">{{ $peminjaman->tgl_pinjam->format('d F Y') }}</dd>

                    <dt class="col-sm-3">Tanggal Kembali</dt>
                    <dd class="col-sm-9">
                        {{ $peminjaman->tgl_kembali->format('d F Y') }}
                        @if($peminjaman->jam_mulai && $peminjaman->jam_selesai)
                            ({{ $peminjaman->jam_mulai }} - {{ $peminjaman->jam_selesai }})
                        @endif
                    </dd>

                    <dt class="col-sm-3">Tujuan</dt>
                    <dd class="col-sm-9">{{ $peminjaman->tujuan ?? '-' }}</dd>

                    @if($peminjaman->alasan_tolak)
                        <dt class="col-sm-3">Alasan Tolak</dt>
                        <dd class="col-sm-9 text-danger">{{ $peminjaman->alasan_tolak }}</dd>
                    @endif

                    @if($peminjaman->disetujuioleh)
                        <dt class="col-sm-3">Disetujui Oleh</dt>
                        <dd class="col-sm-9">{{ $peminjaman->disetujuioleh->name ?? '-' }}</dd>
                    @endif

                    @if($peminjaman->kondisi_kembali)
                        <dt class="col-sm-3">Kondisi Kembali</dt>
                        <dd class="col-sm-9">{{ $peminjaman->kondisi_kembali }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-box"></i> Alat</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr><th>Alat</th><th>Kode</th><th>Kategori</th><th class="text-end">Jumlah</th></tr>
                    </thead>
                    <tbody>
                        @forelse($peminjaman->details as $d)
                            <tr>
                                <td>{{ $d->alat->nama ?? '-' }}</td>
                                <td><code>{{ $d->alat->kode ?? '-' }}</code></td>
                                <td>{{ $d->alat->kategori->nama ?? '-' }}</td>
                                <td class="text-end">{{ $d->jumlah }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada alat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @if(auth()->user()->isLaboran())
        @if($peminjaman->status === 'pending')
        <div class="card mb-4" id="approve">
            <div class="card-header"><i class="bi bi-check-circle"></i> Proses Peminjaman</div>
            <div class="card-body">
                <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Kecakakan</label>
                        <div class="d-flex gap-2">
                            <button type="submit" name="status" value="disetujui" class="btn btn-success flex-fill">
                                <i class="bi bi-check-lg"></i> Setujui
                            </button>
                            <button type="submit" name="status" value="ditolak" class="btn btn-danger flex-fill" id="btnTolak">
                                <i class="bi bi-x-lg"></i> Tolak
                            </button>
                        </div>
                    </div>
                    <div class="mb-3 d-none" id="alasanBox">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="alasan_tolak" class="form-control" rows="3" placeholder="Jelaskan alasan penolakan..."></textarea>
                    </div>
                </form>
            </div>
        </div>
        @endif

        @if($peminjaman->status === 'disetujui')
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-box-arrow-down"></i> Serah Terima</div>
            <div class="card-body">
                <form action="{{ route('peminjaman.serah-terima', $peminjaman->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Serah terima alat? Stok akan berkurang.');">
                        <i class="bi bi-box-arrow-down"></i> Serah Terima Alat
                    </button>
                </form>
            </div>
        </div>
        @endif

        @if(in_array($peminjaman->status, ['dipinjam', 'terlambat']))
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-box-arrow-up"></i> Pengembalian</div>
            <div class="card-body">
                <a href="{{ route('peminjaman.kembali', $peminjaman->id) }}" class="btn btn-warning w-100">
                    <i class="bi bi-box-arrow-up"></i> Proses Pengembalian
                </a>
            </div>
        </div>
        @endif
        @endif

        @if($peminjaman->status === 'pending' && auth()->user()->role === 'peminjam')
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-x-circle"></i> Batalkan</div>
            <div class="card-body">
                <form action="{{ route('peminjaman.batalkan', $peminjaman->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Batalkan peminjaman ini?');">
                        <i class="bi bi-x-circle"></i> Batalkan Peminjaman
                    </button>
                </form>
            </div>
        </div>
        @endif

        @if($peminjaman->status === 'pending' && auth()->user()->role === 'peminjam')
            <form id="tolakForm" action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="ditolak">
            </form>
        @endif
    </div>
</div>

<script>
document.getElementById('btnTolak')?.addEventListener('click', function(e) {
    var alasan = prompt('Masukkan alasan penolakan:');
    if (alasan === null) e.preventDefault();
    if (alasan === '') e.preventDefault();
    var input = document.querySelector('#approve input[name=alasan_tolak]');
    var textarea = document.querySelector('#approve textarea[name=alasan_tolak]');
    if (textarea) textarea.value = alasan;
    document.getElementById('alasanBox').classList.remove('d-none');
});
</script>
@endsection
