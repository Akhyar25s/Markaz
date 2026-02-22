<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $fillable = [
        'id_halaqah',
        'judul_kegiatan',
        'deskripsi',
        'tanggal_kegiatan',
        'created_by',
    ];

    public function halaqah()
    {
        return $this->belongsTo(Halaqah::class, 'id_halaqah');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function realisasi()
    {
        return $this->hasMany(Realisasi::class, 'id_kegiatan');
    }
}
