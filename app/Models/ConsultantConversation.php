<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultantConversation extends Model
{
    protected $table = 'consultant_conversations';

    protected $fillable = [
        'event_id',
        'member_id',
        'booking_id',
        'consultant_member_id',
        'consultant_company_id',
        'status',
        'last_message_at',
        'member_last_read_at',
        'admin_last_read_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'member_last_read_at' => 'datetime',
        'admin_last_read_at' => 'datetime',
    ];

    public function messages()
    {
        return $this->hasMany(ConsultantMessage::class, 'conversation_id')->orderBy('id');
    }

    public function member()
    {
        return $this->belongsTo(ResearchCafe::class, 'member_id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function consultant()
    {
        return $this->belongsTo(ResearchCafe::class, 'consultant_member_id');
    }

    /**
     * Count of member messages the admin has not read yet.
     */
    public function unreadForAdmin(): int
    {
        return $this->messages()
            ->where('sender_type', 'member')
            ->when($this->admin_last_read_at, function ($q) {
                $q->where('created_at', '>', $this->admin_last_read_at);
            })
            ->count();
    }

    /**
     * Count of admin replies the member has not read yet.
     */
    public function unreadForMember(): int
    {
        return $this->messages()
            ->where('sender_type', 'admin')
            ->when($this->member_last_read_at, function ($q) {
                $q->where('created_at', '>', $this->member_last_read_at);
            })
            ->count();
    }
}
