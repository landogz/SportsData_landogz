<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InmateAccountPaymentHistory extends Model
{
    use HasFactory;

    protected $table = 'inmate_account_payment_histories';

    protected $fillable = [
        'inmate_account_id',
        'user_id',
        'payment_date',
        'payment_method',
        'payment_amount',
        'payee_name',
        'payee_email',
        'payee_mobile',
        'remarks',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'payment_amount' => 'decimal:2',
    ];

    public function inmateAccount()
    {
        return $this->belongsTo(InmateAccount::class, 'inmate_account_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
