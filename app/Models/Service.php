<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'id_service';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_service',
        'jenis_service',
        'harga',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    public function details()
    {
        return $this->hasMany(Detail::class, 'id_service', 'id_service');
    }

    public function antrianServices()
    {
        return $this->belongsToMany(
            AntrianService::class,
            'detail',
            'id_service',
            'id_urut',
            'id_service',
            'id_urut'
        );
    }
}
