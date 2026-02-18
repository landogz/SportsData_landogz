<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MailMessage extends Model
{
    use HasFactory;

    protected $table = 'mail_messages';

    protected $fillable = [
        'user_id',
        'subject',
        'body',
        'is_draft',
        'sent_at',
    ];

    protected $casts = [
        'is_draft' => 'boolean',
        'sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recipients()
    {
        return $this->belongsToMany(InmateAccount::class, 'mail_message_recipients', 'mail_message_id', 'inmate_account_id')
            ->withTimestamps();
    }
}
