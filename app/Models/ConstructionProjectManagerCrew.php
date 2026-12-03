<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionProjectManagerCrew extends Model
{
    protected $table = 'b0221_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'active_crew', 'overtime_ok', 'badge_code', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
