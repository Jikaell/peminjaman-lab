<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $fillable = ['nama', 'lab_id'];

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }

    public function alat()
    {
        return $this->hasMany(Alat::class);
    }
}
