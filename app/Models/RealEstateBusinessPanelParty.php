<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateBusinessPanelParty extends Model
{
    protected $table = 'b0450_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'account_note', 'money_amount', 'approved_flag'];

    protected $casts = ['credit_ok' => 'boolean', 'money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
