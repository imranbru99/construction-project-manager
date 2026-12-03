<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionProjectManagerSupply extends Model
{
    protected $table = 'b0221_supply';

    protected $fillable = ['item_name', 'last_cost', 'lead_days', 'preferred', 'contract_until', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
