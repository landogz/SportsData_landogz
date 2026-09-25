<?php

namespace App\Models\JobJar;

use App\Models\Concerns\HasUuidKey;
use Illuminate\Database\Eloquent\Model;

class JobJarChatThread extends Model
{
    use HasUuidKey;

    protected $table = 'job_jar_chat_threads';

    protected $fillable = [
        'project_id',
        'title',
    ];

    public function project()
    {
        return $this->belongsTo(JobJarProject::class, 'project_id');
    }

    public function messages()
    {
        return $this->hasMany(JobJarChatMessage::class, 'thread_id')->orderBy('created_at');
    }
}
