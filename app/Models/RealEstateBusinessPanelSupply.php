<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateBusinessPanelSupply extends Model
{
    protected $table = 'b0450_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'lead_days', 'min_order', 'tax_number'];

    protected $casts = [];
}
