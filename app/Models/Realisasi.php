<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Realisasi extends Model
{
    protected $table = 'realisasi';

    protected $fillable = [
        'id_kegiatan',
        'deskripsi_target',
        'nilai_target',
        'nilai_realisasi',
        'persentase_capaian',
        'status_capaian',
        'tanggal_input',
    ];

    protected $casts = [
        'tanggal_input' => 'date',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan');
    }
}
