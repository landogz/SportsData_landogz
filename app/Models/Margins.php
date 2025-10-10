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
        'text1',
        'text2',
        'result',
        'rating',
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
