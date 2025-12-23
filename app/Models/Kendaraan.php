<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';
    protected $primaryKey = 'no_police';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'no_police',
        'nama_kendaraan',
        'jenis_kendaraan',
        'id_customer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_customer', 'id_customer');
    }

    public function antrianServices()
    {
        return $this->hasMany(AntrianService::class, 'no_police', 'no_police');
    }
}
