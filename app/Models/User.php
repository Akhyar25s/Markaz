<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'user';

    protected $fillable = [
        'nama',
        'no_hp',
        'password',
        'alamat_id',
        'id_role',
    ];

    public function alamat()
    {
        return $this->belongsTo(Alamat::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role');
    }

    public function anggota_halaqah()
    {
        return $this->hasMany(AnggotaHalaqah::class, 'id_user');
    }
}
