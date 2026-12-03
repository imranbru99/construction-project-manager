<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionProjectManagerRecord extends Model
{
    protected $table = 'b0221_record';

    protected $fillable = ['job_code', 'client_name', 'started_on', 'location_name', 'window_end', 'approved_flag'];

    protected $casts = ['started_on' => 'date', 'window_end' => 'datetime', 'approved_flag' => 'boolean'];
}
