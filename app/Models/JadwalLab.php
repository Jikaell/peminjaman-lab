<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalLab extends Model
{
    protected $table = 'jadwal_lab';
    protected $fillable = ['lab_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'kegiatan'];

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }
}
