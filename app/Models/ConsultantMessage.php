<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultantMessage extends Model
{
    protected $table = 'consultant_messages';

    protected $fillable = [
        'conversation_id',
        'sender_type',
        'sender_id',
        'body',
    ];

    public function conversation()
    {
        return $this->belongsTo(ConsultantConversation::class, 'conversation_id');
    }
}
