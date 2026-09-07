<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'service_id',
        'deskripsi_kebutuhan',
        'metode_pelayanan',
        'lokasi_pelayanan',
        'tanggal_pelayanan',
        'waktu_pelayanan',
        'status',
    ];

    protected $casts = [
        'tanggal_pelayanan' => 'date',
        'waktu_pelayanan' => 'datetime:H:i',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'service_request_id');
    }
}