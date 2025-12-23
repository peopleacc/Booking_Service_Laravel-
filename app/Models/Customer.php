<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    protected $table = 'customers';
    protected $primaryKey = 'id_customer';

    protected $fillable = [
        'nama_customer',
        'email',
        'password_customer',
        'no_telepon',
    ];

    protected $hidden = [
        'password_customer',
    ];

    public function getAuthPassword()
    {
        return $this->password_customer;
    }

    public function kendaraan()
    {
        return $this->hasMany(Kendaraan::class, 'id_customer', 'id_customer');
    }

    public function antrianServices()
    {
        return $this->hasManyThrough(
            AntrianService::class,
            Kendaraan::class,
            'id_customer',
            'no_police',
            'id_customer',
            'no_police'
        );
    }
}
