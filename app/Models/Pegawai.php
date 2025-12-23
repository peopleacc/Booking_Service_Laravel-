<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pegawai extends Authenticatable
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id_pegawai';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pegawai',
        'nama',
        'email',
        'password_pegawai',
        'no_telepon',
    ];

    protected $hidden = [
        'password_pegawai',
    ];

    public function getAuthPassword()
    {
        return $this->password_pegawai;
    }
}
