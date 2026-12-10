<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusLog extends Model
{
    protected $table = 'status_log';
    protected $fillable = [
        'peminjaman_id', 'user_id',
        'status_sebelum', 'status_sesudah', 'keterangan',
    ];

    public $timestamps = false;

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
