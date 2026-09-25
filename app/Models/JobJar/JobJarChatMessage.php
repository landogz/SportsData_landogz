<?php

namespace App\Models\JobJar;

use App\Models\Concerns\HasUuidKey;
use Illuminate\Database\Eloquent\Model;

class JobJarChatMessage extends Model
{
    use HasUuidKey;

    protected $table = 'job_jar_chat_messages';

    protected $fillable = [
        'thread_id',
        'role',
        'body',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function thread()
    {
        return $this->belongsTo(JobJarChatThread::class, 'thread_id');
    }
}
