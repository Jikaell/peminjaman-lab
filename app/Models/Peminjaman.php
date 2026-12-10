<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $fillable = [
        'kode', 'user_id', 'lab_id',
        'tgl_pinjam', 'tgl_kembali',
        'jam_mulai', 'jam_selesai', 'tujuan',
        'status', 'alasan_tolak', 'disetujui_oleh',
        'tgl_kembali_aktual', 'kondisi_kembali',
    ];

    protected $casts = [
        'tgl_pinjam' => 'date',
        'tgl_kembali' => 'date',
        'tgl_kembali_aktual' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }

    public function disetujuioleh()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function details()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }

    public function statusLog()
    {
        return $this->hasMany(StatusLog::class);
    }

    public function getJumlahDetail(): int
    {
        return $this->details()->sum('jumlah');
    }

    public function isOverdue(): bool
    {
        return $this->status === 'dipinjam'
            && $this->tgl_kembali
            && now()->startOfDay()->gt($this->tgl_kembali->startOfDay());
    }

    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['pending', 'disetujui', 'dipinjam']);
    }

    public function scopeTerlambat($query)
    {
        return $query->where('status', 'terlambat');
    }
}
