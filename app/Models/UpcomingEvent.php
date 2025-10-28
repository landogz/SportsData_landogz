<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpcomingEvent extends Model
{
    use HasFactory;

    // Explicitly set the table name
    protected $table = 'upcoming_events';

    // Primary key
    protected $primaryKey = 'id';

    // Disable timestamps since your table has no created_at/updated_at columns
    public $timestamps = false;

    // Allow mass assignment for these fields
    protected $fillable = [
        'event_id',
        'team_id',
        'team_name',
        'game_date',
        'su',
        'pf_pa',
        'line',
        'role',
        'ou',
        'rvng',
        'league',
        'side',
        'ats_series',
        'game_no_mrt',
    ];
}
