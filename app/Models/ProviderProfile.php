<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProviderProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_id',
        'bio',
        'pengalaman',
        'area_layanan',
        'bukti',
        'status_verifikasi',
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }
}