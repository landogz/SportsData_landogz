<?php

namespace App\Models\JobJar;

use App\Models\Concerns\HasUuidKey;
use Illuminate\Database\Eloquent\Model;

class JobJarProject extends Model
{
    use HasUuidKey;

    protected $table = 'job_jar_projects';

    protected $fillable = [
        'title',
        'summary',
        'money_hypothesis',
        'status',
        'tenant_slug',
    ];

    public function plans()
    {
        return $this->hasMany(JobJarPlan::class, 'project_id');
    }

    public function threads()
    {
        return $this->hasMany(JobJarChatThread::class, 'project_id');
    }

    public function tickets()
    {
        return $this->hasMany(JobJarTicket::class, 'project_id');
    }

    public function moneyLedger()
    {
        return $this->hasMany(JobJarMoneyLedger::class, 'project_id');
    }
}
