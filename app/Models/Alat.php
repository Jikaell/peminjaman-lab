<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';
    protected $fillable = [
        'nama', 'kode', 'lab_id', 'kategori_id',
        'stok_total', 'stok_tersedia', 'stok_rusak',
        'keterangan', 'aktif',
    ];

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }
}
