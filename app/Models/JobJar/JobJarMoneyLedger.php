<?php

namespace App\Models\JobJar;

use App\Models\Concerns\HasUuidKey;
use Illuminate\Database\Eloquent\Model;

class JobJarMoneyLedger extends Model
{
    use HasUuidKey;

    protected $table = 'job_jar_money_ledger';

    protected $fillable = [
        'plan_id',
        'project_id',
        'tag',
        'result',
        'note',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function plan()
    {
        return $this->belongsTo(JobJarPlan::class, 'plan_id');
    }

    public function project()
    {
        return $this->belongsTo(JobJarProject::class, 'project_id');
    }
}
