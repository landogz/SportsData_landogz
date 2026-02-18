<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InmateFacility extends Model
{
    use HasFactory;

    protected $table = 'inmate_facilities';

    protected $fillable = ['name', 'address', 'city', 'state', 'zip_code'];

    public function inmateAccounts()
    {
        return $this->hasMany(InmateAccount::class, 'inmate_facility_id');
    }
}
