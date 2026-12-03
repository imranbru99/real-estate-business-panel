<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateBusinessPanelCash extends Model
{
    protected $table = 'b0450_cash';

    protected $fillable = ['currency_code', 'late_fee', 'money_note', 'paid_amount', 'money_state', 'chase_on'];

    protected $casts = ['late_fee' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
