<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessMultiUserCash extends Model
{
    protected $table = 'b0943_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'reference_code', 'currency_code', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'late_fee' => 'decimal:2'];
}
