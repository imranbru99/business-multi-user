<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessMultiUserSupply extends Model
{
    protected $table = 'b0943_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'lead_days', 'preferred', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
