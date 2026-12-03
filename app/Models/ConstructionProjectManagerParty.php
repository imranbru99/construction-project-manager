<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionProjectManagerParty extends Model
{
    protected $table = 'b0221_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'channel_name', 'location_name', 'handler_name'];

    protected $casts = [];
}
