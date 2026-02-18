<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InmateAccount extends Model
{
    use HasFactory;

    protected $table = 'inmate_accounts';

    protected $fillable = [
        'name',
        'inmate_id',
        'sub_options',
        'sub_exp_date',
        'sms_number',
        'sms_exp_date',
        'inmate_facility_id',
        'corrlinks_account_id',
        'remarks',
    ];

    protected $casts = [
        'sub_exp_date' => 'date',
        'sms_exp_date' => 'date',
    ];

    public function inmateFacility()
    {
        return $this->belongsTo(InmateFacility::class, 'inmate_facility_id');
    }

    public function corrlinksAccount()
    {
        return $this->belongsTo(CorrlinksAccount::class, 'corrlinks_account_id');
    }

    public function mailMessages()
    {
        return $this->belongsToMany(MailMessage::class, 'mail_message_recipients', 'inmate_account_id', 'mail_message_id')
            ->withTimestamps();
    }
}
