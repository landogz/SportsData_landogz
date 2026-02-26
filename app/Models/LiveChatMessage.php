<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveChatMessage extends Model
{
    protected $table = 'live_chat_messages';

    protected $fillable = ['user_identifier', 'user_name', 'message', 'is_pinned', 'is_approved'];

    protected $casts = [
        'is_pinned' => 'boolean',
        'is_approved' => 'boolean',
    ];

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePinnedFirst($query)
    {
        return $query->orderByDesc('is_pinned')->orderBy('created_at');
    }
}
