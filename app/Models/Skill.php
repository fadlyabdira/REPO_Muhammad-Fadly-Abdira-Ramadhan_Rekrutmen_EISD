<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_skill',
        'deskripsi',
    ];

    public function providers()
    {
        return $this->belongsToMany(
            User::class,
            'provider_skill',
            'skill_id',
            'provider_id'
        );
    }

    public function services()
    {
        return $this->belongsToMany(
            Service::class,
            'service_skill',
            'skill_id',
            'service_id'
        );
    }
}