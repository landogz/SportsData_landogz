<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrlinksAccount extends Model
{
    use HasFactory;

    protected $table = 'corrlinks_accounts';

    protected $fillable = ['username', 'password', 'google_password'];

    protected $hidden = ['password', 'google_password'];

    public function inmateAccounts()
    {
        return $this->hasMany(InmateAccount::class, 'corrlinks_account_id');
    }
}
