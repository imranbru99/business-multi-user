<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessMultiUserParty extends Model
{
    protected $table = 'b0943_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'owner_name', 'approved_flag', 'renewal_on'];

    protected $casts = ['approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
