<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lab extends Model
{
    protected $table = 'labs';
    protected $fillable = ['nama', 'lokasi', 'deskripsi', 'aktif'];

    public function kategori()
    {
        return $this->hasMany(Kategori::class);
    }

    public function alat()
    {
        return $this->hasMany(Alat::class);
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalLab::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
