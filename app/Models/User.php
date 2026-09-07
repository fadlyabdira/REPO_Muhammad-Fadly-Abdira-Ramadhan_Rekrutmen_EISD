<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_telepon',
        'alamat',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function providerProfile()
    {
        return $this->hasOne(ProviderProfile::class, 'provider_id');
    }

    public function skills()
    {
        return $this->belongsToMany(
            Skill::class,
            'provider_skill',
            'provider_id',
            'skill_id'
        );
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'provider_id');
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'customer_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'customer_id');
    }

    public function customerConversations()
    {
        return $this->hasMany(Conversation::class, 'customer_id');
    }

    public function providerConversations()
    {
        return $this->hasMany(Conversation::class, 'provider_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
    
}