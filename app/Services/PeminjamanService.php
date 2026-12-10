<?php

namespace App\Services;

use App\Models\Alat;
use App\Models\JadwalLab;
use App\Models\Peminjaman;
use App\Models\StatusLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PeminjamanService
{
    /**
     * Cek apakah jadwal lab bentrok dengan jadwal yang ada.
     * Bentrok = interval beririsan: mulai_baru < selesai_lama DAN selesai_baru > mulai_lama.
     */
    public function jadwalBentrok(int $labId, string $tanggal, string $jamMulai, string $jamSelesai, ?int $peminjamanId = null): bool
    {
        // Cek jadwal lab tetap (kuliah, dll)
        $bentrokJadwalLab = JadwalLab::where('lab_id', $labId)
            ->whereDate('tanggal', $tanggal)
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->exists();

        if ($bentrokJadwalLab) {
            return true;
        }

        // Cek peminjaman lain yang sudah disetujui/dipinjam
        $query = Peminjaman::where('lab_id', $labId)
            ->whereDate('tgl_pinjam', '<=', $tanggal)
            ->whereDate('tgl_kembali', '>=', $tanggal)
            ->whereIn('status', ['disetujui', 'dipinjam']);

        if ($peminjamanId) {
            $query->where('id', '!=', $peminjamanId);
        }

        return $query->where(function ($q) use ($jamMulai, $jamSelesai) {
            // Bentrok jika jam beririsan ATAU peminjaman full-day
            $q->where(function ($q2) use ($jamMulai, $jamSelesai) {
                $q2->whereNotNull('jam_mulai')
                   ->where('jam_mulai', '<', $jamSelesai)
                   ->where('jam_selesai', '>', $jamMulai);
            });
        })->exists();
    }

    /**
     * Cek apakah peminjam sudah punya peminjaman aktif (pending/disetujui/dipinjam/terlambat).
     */
    public function sudahPeminjamanTerlambat(User $user): bool
    {
        return Peminjaman::where('user_id', $user->id)
            ->where('status', 'terlambat')
            ->exists();
    }

    /**
     * Hitung jumlah peminjaman aktif peminjam.
     */
    public function jumlahPeminjamanAktif(User $user): int
    {
        return Peminjaman::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'disetujui', 'dipinjam'])
            ->count();
    }

    /**
     * Buat peminjaman baru + detail + status_log dalam satu transaksi.
     */
    public function buatPeminjaman(User $user, array $data, array $details): Peminjaman
    {
        return DB::transaction(function () use ($user, $data, $details) {
            // Cek BR-03: maksimal 3 peminjaman aktif
            if ($this->jumlahPeminjamanAktif($user) >= 3) {
                throw new \Exception("Maksimal 3 peminjaman aktif. Anda sudah punya {$this->jumlahPeminjamanAktif($user)} peminjaman aktif.");
            }

            // Cek BR-03 edge: ada peminjaman terlambat
            if ($this->sudahPeminjamanTerlambat($user)) {
                throw new \Exception("Anda punya peminjaman terlambat yang belum dikembalikan. Kembalikan dulu.");
            }

            // Cek BR-01: stok mencukupi (dengan lockForUpdate)
            $alatIds = array_column($details, 'alat_id');
            $jumlahPerAlat = [];
            foreach ($details as $d) {
                $jumlahPerAlat[$d['alat_id']] = ($jumlahPerAlat[$d['alat_id']] ?? 0) + $d['jumlah'];
            }

            $alatList = Alat::whereIn('id', $alatIds)->lockForUpdate()->get();
            foreach ($alatList as $alat) {
                $permintaan = $jumlahPerAlat[$alat->id] ?? 0;
                if ($alat->stok_tersedia < $permintaan) {
                    throw new \Exception("Stok {$alat->nama} tidak mencukupi. Tersedia: {$alat->stok_tersedia}, diminta: {$permintaan}.");
                }
            }

            // Cek BR-02: jadwal bentrok
            if (!empty($data['jam_mulai']) && !empty($data['jam_selesai'])) {
                if ($this->jadwalBentrok($data['lab_id'], $data['tgl_pinjam'], $data['jam_mulai'], $data['jam_selesai'])) {
                    throw new \Exception("Jadwal lab bentrok dengan jadwal yang sudah ada.");
                }
            }

            // Buat peminjaman
            $peminjaman = Peminjaman::create([
                'kode' => 'PIN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'user_id' => $user->id,
                'lab_id' => $data['lab_id'],
                'tgl_pinjam' => $data['tgl_pinjam'],
                'tgl_kembali' => $data['tgl_kembali'],
                'jam_mulai' => $data['jam_mulai'] ?? null,
                'jam_selesai' => $data['jam_selesai'] ?? null,
                'tujuan' => $data['tujuan'] ?? null,
                'status' => 'pending',
            ]);

            // Buat detail peminjaman
            foreach ($details as $d) {
                \App\Models\DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'alat_id' => $d['alat_id'],
                    'jumlah' => $d['jumlah'],
                ]);
            }

            // Log status
            StatusLog::create([
                'peminjaman_id' => $peminjaman->id,
                'user_id' => $user->id,
                'status_sebelum' => null,
                'status_sesudah' => 'pending',
                'keterangan' => 'Peminjaman diajukan',
                'created_at' => now(),
            ]);

            return $peminjaman;
        });
    }

    /**
     * Setujui peminjaman (laboran/admin).
     */
    public function setujuiPeminjaman(Peminjaman $peminjaman, User $pengesah): void
    {
        DB::transaction(function () use ($peminjaman, $pengesah) {
            // Cek stok sekali lagi
            $details = $peminjaman->details()->with('alat')->get();
            foreach ($details as $detail) {
                if ($detail->alat->stok_tersedia < $detail->jumlah) {
                    throw new \Exception("Stok {$detail->alat->nama} tidak mencukupi. Tersedia: {$detail->alat->stok_tersedia}, diminta: {$detail->jumlah}.");
                }
            }

            $peminjaman->update([
                'status' => 'disetujui',
                'disetujui_oleh' => $pengesah->id,
            ]);

            StatusLog::create([
                'peminjaman_id' => $peminjaman->id,
                'user_id' => $pengesah->id,
                'status_sebelum' => 'pending',
                'status_sesudah' => 'disetujui',
                'keterangan' => 'Peminjaman disetujui',
                'created_at' => now(),
            ]);
        });
    }

    /**
     * Tolak peminjaman (laboran/admin).
     */
    public function tolakPeminjaman(Peminjaman $peminjaman, User $penolak, string $alasan): void
    {
        DB::transaction(function () use ($peminjaman, $penolak, $alasan) {
            $peminjaman->update([
                'status' => 'ditolak',
                'alasan_tolak' => $alasan,
            ]);

            StatusLog::create([
                'peminjaman_id' => $peminjaman->id,
                'user_id' => $penolak->id,
                'status_sebelum' => 'pending',
                'status_sesudah' => 'ditolak',
                'keterangan' => $alasan,
                'created_at' => now(),
            ]);
        });
    }

    /**
     * Batalkan peminjaman (peminjam sendiri, sebelum serah terima).
     */
    public function batalkanPeminjaman(Peminjaman $peminjaman, User $peminjam): void
    {
        DB::transaction(function () use ($peminjaman, $peminjam) {
            if ($peminjaman->status !== 'pending' && $peminjaman->status !== 'disetujui') {
                throw new \Exception("Peminjaman tidak bisa dibatalkan dari status {$peminjaman->status}.");
            }

            $peminjaman->update(['status' => 'dibatalkan']);

            StatusLog::create([
                'peminjaman_id' => $peminjaman->id,
                'user_id' => $peminjam->id,
                'status_sebelum' => $peminjaman->status === 'pending' ? 'pending' : 'disetujui',
                'status_sesudah' => 'dibatalkan',
                'keterangan' => 'Peminjaman dibatalkan',
                'created_at' => now(),
            ]);
        });
    }

    /**
     * Serah terima: Disetujui → Dipinjam. Kurangi stok dalam transaksi.
     */
    public function serahTerima(Peminjaman $peminjaman, User $laboran): void
    {
        DB::transaction(function () use ($peminjaman, $laboran) {
            if ($peminjaman->status !== 'disetujui') {
                throw new \Exception("Peminjaman harus berstatus Disetujui untuk serah terima.");
            }

            // Kurangi stok dengan lock
            $details = $peminjaman->details()->with('alat')->get();
            foreach ($details as $detail) {
                $alat = Alat::where('id', $detail->alat_id)->lockForUpdate()->firstOrFail();
                if ($alat->stok_tersedia < $detail->jumlah) {
                    throw new \Exception("Stok {$alat->nama} tidak mencukupi. Tersedia: {$alat->stok_tersedia}, diminta: {$detail->jumlah}.");
                }
                $alat->stok_tersedia -= $detail->jumlah;
                $alat->save();
            }

            $peminjaman->update(['status' => 'dipinjam']);

            StatusLog::create([
                'peminjaman_id' => $peminjaman->id,
                'user_id' => $laboran->id,
                'status_sebelum' => 'disetujui',
                'status_sesudah' => 'dipinjam',
                'keterangan' => 'Serah terima alat',
                'created_at' => now(),
            ]);
        });
    }

    /**
     * Pengembalian: Dipinjam/Terlambat → Selesai.
     * $details: [alat_id => ['jumlah_kembali' => int, 'kondisi_kembali' => 'baik'|'rusak'|'hilang']]
     */
    public function kembalikan(Peminjaman $peminjaman, User $laboran, array $details): void
    {
        DB::transaction(function () use ($peminjaman, $laboran, $details) {
            if (!in_array($peminjaman->status, ['dipinjam', 'terlambat'])) {
                throw new \Exception("Peminjaman harus berstatus Dipinjam atau Terlambat untuk pengembalian.");
            }

            $peminjamanDetails = $peminjaman->details()->with('alat')->get();
            $kondisiKembali = [];

            foreach ($peminjamanDetails as $pd) {
                $input = $details[$pd->alat_id] ?? null;
                if (!$input) {
                    throw new \Exception("Detail pengembalian untuk {$pd->alat->nama} tidak diisi.");
                }

                $jumlahKembali = (int) $input['jumlah_kembali'];
                $kondisi = $input['kondisi_kembali'];

                if ($jumlahKembali > $pd->jumlah) {
                    throw new \Exception("Jumlah kembali untuk {$pd->alat->nama} melebihi jumlah dipinjam ({$pd->jumlah}).");
                }

                // Update detail
                $pd->update([
                    'jumlah_kembali' => $jumlahKembali,
                    'kondisi_kembali' => $kondisi,
                ]);

                // Update stok alat
                $alat = Alat::where('id', $pd->alat_id)->lockForUpdate()->firstOrFail();

                if ($kondisi === 'baik') {
                    $alat->stok_tersedia += $jumlahKembali;
                } elseif ($kondisi === 'rusak') {
                    $rusak = $jumlahKembali;
                    $alat->stok_rusak += $rusak;
                } elseif ($kondisi === 'hilang') {
                    $hilang = $jumlahKembali;
                    $alat->stok_total -= $hilang;
                }

                $alat->save();
                $kondisiKembali[] = "{$pd->alat->nama}: {$jumlahKembali} x {$kondisi}";
            }

            $peminjaman->update([
                'status' => 'selesai',
                'tgl_kembali_aktual' => now()->format('Y-m-d'),
                'kondisi_kembali' => implode('; ', $kondisiKembali),
            ]);

            StatusLog::create([
                'peminjaman_id' => $peminjaman->id,
                'user_id' => $laboran->id,
                'status_sebelum' => $peminjaman->status === 'dipinjam' ? 'dipinjam' : 'terlambat',
                'status_sesudah' => 'selesai',
                'keterangan' => 'Pengembalian: ' . implode('; ', $kondisiKembali),
                'created_at' => now(),
            ]);
        });
    }

    /**
     * Tandai peminjaman terlambat (system job).
     */
    public function tandaiTerlambat(Peminjaman $peminjaman): void
    {
        if ($peminjaman->status !== 'dipinjam') {
            return;
        }

        if ($peminjaman->isOverdue()) {
            $peminjaman->update(['status' => 'terlambat']);
            StatusLog::create([
                'peminjaman_id' => $peminjaman->id,
                'user_id' => null,
                'status_sebelum' => 'dipinjam',
                'status_sesudah' => 'terlambat',
                'keterangan' => 'Sistem menandai peminjaman terlambat',
                'created_at' => now(),
            ]);
        }
    }
}
