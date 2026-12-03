<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessMultiUserDiary extends Model
{
    protected $table = 'b0943_diary';

    protected $fillable = ['entry_title', 'happened_on', 'location_name', 'attachment_ref', 'minutes_spent', 'next_step'];

    protected $casts = ['happened_on' => 'date'];
}
