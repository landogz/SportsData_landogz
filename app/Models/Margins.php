<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Margins extends Model
{
    use HasFactory;

    protected $table = 'margins';

    protected $fillable = [
        'team_id',
        'opposite_team_id',
        'rot1',
        'rot2',
        'text1',
        'text2',
        'text3',
        'text4',
        'logo',
        'duplicate',
        'result',
        'rating',
        'sport'
    ];

    protected $casts = [
        'team_id' => 'integer',
        'rot1' => 'string',
        'rot2' => 'string',
    ];

    // Relationship with Teams model
    public function team()
    {
        return $this->belongsTo(Teams::class, 'team_id', 'team_id');
    }
}
