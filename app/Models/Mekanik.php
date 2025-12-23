<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mekanik extends Model
{
    protected $table = 'mekanik';
    protected $primaryKey = 'id_mekanik';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_mekanik',
        'nama',
        'status_hadir',
        'no_telepon',
    ];

    public function antrianServices()
    {
        return $this->hasMany(AntrianService::class, 'id_mekanik', 'id_mekanik');
    }

    public function scopeAktif($query)
    {
        return $query->where('status_hadir', 'aktif');
    }

    public function scopeAvailable($query)
    {
        return $query->aktif()
            ->whereDoesntHave('antrianServices', function ($q) {
                $q->where('status_service', 'processed');
            });
    }
}
