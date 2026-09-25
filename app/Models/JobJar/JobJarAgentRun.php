<?php

namespace App\Models\JobJar;

use App\Models\Concerns\HasUuidKey;
use Illuminate\Database\Eloquent\Model;

class JobJarAgentRun extends Model
{
    use HasUuidKey;

    protected $table = 'job_jar_agent_runs';

    protected $fillable = [
        'plan_id',
        'cursor_agent_id',
        'cursor_run_id',
        'agent_url',
        'status',
        'prompt',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function plan()
    {
        return $this->belongsTo(JobJarPlan::class, 'plan_id');
    }
}
