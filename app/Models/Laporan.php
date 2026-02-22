<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';
    protected $fillable = ['id_halaqah', 'id_periode', 'total_kegiatan', 'rata_rata_capaian', 'tanggal_generate', 'dibuat_oleh'];
    protected $casts = ['tanggal_generate' => 'datetime', 'rata_rata_capaian' => 'decimal:2'];

    public function halaqah()
    {
        return $this->belongsTo(Halaqah::class, 'id_halaqah');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
