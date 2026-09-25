<?php

namespace App\Models\JobJar;

use App\Models\Concerns\HasUuidKey;
use Illuminate\Database\Eloquent\Model;

class JobJarPlan extends Model
{
    use HasUuidKey;

    protected $table = 'job_jar_plans';

    protected $fillable = [
        'project_id',
        'title',
        'definition',
        'goals',
        'lane',
        'priority',
        'target_date',
        'owner',
        'napkin_text',
        'money_hypothesis',
        'money_tag',
        'money_result',
        'money_outcome',
        'status',
    ];

    protected $casts = [
        'priority' => 'integer',
        'target_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(JobJarProject::class, 'project_id');
    }

    public function agentRuns()
    {
        return $this->hasMany(JobJarAgentRun::class, 'plan_id')->orderByDesc('created_at');
    }

    public function latestAgentRun()
    {
        return $this->hasOne(JobJarAgentRun::class, 'plan_id')->latestOfMany();
    }

    public function moneyLedger()
    {
        return $this->hasMany(JobJarMoneyLedger::class, 'plan_id');
    }
}
