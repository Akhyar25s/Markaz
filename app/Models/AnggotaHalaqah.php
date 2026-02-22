<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnggotaHalaqah extends Model
{
    protected $table = 'anggota_halaqah';

    protected $fillable = [
        'id_halaqah',
        'id_user',
        'tanggal_bergabung',
        'status_anggota',
    ];

    public function halaqah()
    {
        return $this->belongsTo(Halaqah::class, 'id_halaqah');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
