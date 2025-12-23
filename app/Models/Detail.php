<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail extends Model
{
    protected $table = 'detail';

    protected $fillable = [
        'id_service',
        'id_urut',
        'banyaknya',
        'jumlah',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service', 'id_service');
    }

    public function antrianService()
    {
        return $this->belongsTo(AntrianService::class, 'id_urut', 'id_urut');
    }
}
