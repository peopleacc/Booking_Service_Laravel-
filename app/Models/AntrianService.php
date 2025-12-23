<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntrianService extends Model
{
    protected $table = 'antrian_service';
    protected $primaryKey = 'id_urut';

    protected $fillable = [
        'nomor_urut',
        'no_invoice',
        'id_mekanik',
        'no_police',
        'waktu_service',
        'deskripsi_masalah',
        'status_service',
        'jenis_pembayaran',
        'bukti_pembayaran',
        'tanggal_selesai',
    ];

    protected $casts = [
        'waktu_service' => 'datetime',
        'tanggal_selesai' => 'date',
    ];

    public function mekanik()
    {
        return $this->belongsTo(Mekanik::class, 'id_mekanik', 'id_mekanik');
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'no_police', 'no_police');
    }

    public function details()
    {
        return $this->hasMany(Detail::class, 'id_urut', 'id_urut');
    }

    public function services()
    {
        return $this->belongsToMany(
            Service::class,
            'detail',
            'id_urut',
            'id_service',
            'id_urut',
            'id_service'
        );
    }

    public function getTotalHargaAttribute()
    {
        return $this->services->sum('harga');
    }

    public function scopePending($query)
    {
        return $query->where('status_service', 'pending');
    }

    public function scopeProcessed($query)
    {
        return $query->where('status_service', 'processed');
    }

    public function scopeWaiting($query)
    {
        return $query->where('status_service', 'waiting');
    }

    public function scopeWaitingPayment($query)
    {
        return $query->where('status_service', 'waiting-payment');
    }

    public function scopeFinish($query)
    {
        return $query->where('status_service', 'finish');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status_service', ['pending', 'processed', 'waiting', 'waiting-payment']);
    }
}
