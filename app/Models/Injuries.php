<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Injuries extends Model
{
    use HasFactory;

    protected $table = 'injuries';

    protected $fillable = [
        'team_id',
        'Active',
        'first_name',
        'last_name',
        'position',
        'status',
        'sport'
    ];

    protected $casts = [
        'team_id' => 'integer',
    ];

    // Relationship with Teams model
    public function team()
    {
        return $this->belongsTo(Teams::class, 'team_id', 'team_id');
    }
}
