<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mlbmins extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'MLine',
        'Even',
        'Np',
        'Week_Text',
        'Series_Text',
        'Week_header_Text',
        'Game_Number',
        'Category',
        'Middle_text',
        'game',
        'status'

    ];
}
