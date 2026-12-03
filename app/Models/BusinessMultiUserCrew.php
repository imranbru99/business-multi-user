<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessMultiUserCrew extends Model
{
    protected $table = 'b0943_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'hours_week', 'active_crew', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
