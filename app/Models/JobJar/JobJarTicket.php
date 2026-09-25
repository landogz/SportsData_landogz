<?php

namespace App\Models\JobJar;

use App\Models\Concerns\HasUuidKey;
use Illuminate\Database\Eloquent\Model;

class JobJarTicket extends Model
{
    use HasUuidKey;

    protected $table = 'job_jar_tickets';

    protected $fillable = [
        'project_id',
        'plan_id',
        'napkin_text',
        'claude_definition',
        'status',
    ];

    protected $casts = [
        'claude_definition' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(JobJarProject::class, 'project_id');
    }

    public function plan()
    {
        return $this->belongsTo(JobJarPlan::class, 'plan_id');
    }
}
