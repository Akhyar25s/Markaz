<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Halaqah extends Model
{
    protected $table = 'halaqah';

    protected $fillable = [
        'nama_halaqah',
        'alamat_id',
        'id_pembina',
        'tanggal_dibuat',
        'status',
    ];

    public function alamat()
    {
        return $this->belongsTo(Alamat::class);
    }

    public function pembina()
    {
        return $this->belongsTo(User::class, 'id_pembina');
    }

    public function anggota()
    {
        return $this->hasMany(AnggotaHalaqah::class, 'id_halaqah');
    }

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'id_halaqah');
    }
}
