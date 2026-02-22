<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alamat extends Model
{
    protected $table = 'alamat';
    public $timestamps = false;

    protected $fillable = [
        'nama',
    ];

    public function User()
    {
        return $this->hasMany(User::class);
    }
}
