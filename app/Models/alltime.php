<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class alltime extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'win',
        'loss',
        'profit',
        'category',
        'sport'
    ];
}
