<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionProjectManagerCash extends Model
{
    protected $table = 'b0221_cash';

    protected $fillable = ['payer_name', 'due_on', 'tax_amount', 'late_fee', 'approved_flag', 'money_note'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
