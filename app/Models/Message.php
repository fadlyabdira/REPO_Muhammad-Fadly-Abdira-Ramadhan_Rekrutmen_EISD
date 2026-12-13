<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
   protected $fillable  = [
        'conversation_id',
        'sender_id',
        'isi_pesan',
        'waktu_kirim',
        'status',
    ];

    protected $casts = [
        'waktu_kirim' => 'datetime',
    ];

    public function conversation()
    {
        return $this->belongsTo(
            Conversation::class,
            'conversation_id'
        );
    }

    public function sender()
    {
        return $this->belongsTo(
            User::class,
            'sender_id'
        );
    }
}