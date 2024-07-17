<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpenOdds extends Model
{
    use HasFactory;
    protected $fillable = [
    'rot_team',
    'event_id',
    'event_date',
    'league_name',   
    'league_id',
    'sport_name',
    'sport_id',
    'game',
    'game_price',                      
    'game_head',                      
    'ov_un',                        
    'ov_un_price',                       
    'ov_un_head',                        
    'first_half_game',                        
    'first_half_game_price',                        
    'first_half_game_head',                        
    'first_half_ov_un',                        
    'first_half_ov_un_price',                       
    'first_half_ov_un_head',                       
    'first_half_money_line',                        
    'money_line',                        
    'money_line_head',                     
    'draw',                     
    'total',                        
    'match',                      
    'strokes',                        
    'to_win',                      
    'matchup',                       
    'rounds',                       
    'rounds_price',                       
    'pitcher_full_name',                      
    'pitcher_id',                       
    'pitcher_hand',                       
    'pitcher_name',                       
    'rot',                        
    'event_datetime_input',                      
    'team_id',                        
    'team_name',                    
    'side',                        
    'time_input',                       
    'time_formatted',                      
    'period',                        
    'period_id',                        
    'type',                        
    'sportsbook',                        
    'no_line',                        
    'created_at',
];
}
