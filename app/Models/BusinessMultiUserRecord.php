<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessMultiUserRecord extends Model
{
    protected $table = 'b0943_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'finished', 'owner_name', 'sequence_no'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'finished' => 'boolean'];
}
