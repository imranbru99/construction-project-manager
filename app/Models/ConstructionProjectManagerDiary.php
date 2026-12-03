<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionProjectManagerDiary extends Model
{
    protected $table = 'b0221_diary';

    protected $fillable = ['location_name', 'closed_flag', 'witness_name', 'public_flag', 'diary_note', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
