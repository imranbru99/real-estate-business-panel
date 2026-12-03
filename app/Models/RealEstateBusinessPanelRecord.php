<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateBusinessPanelRecord extends Model
{
    protected $table = 'b0450_record';

    protected $fillable = ['property_code', 'address_line', 'agent_name', 'condition_note', 'source_name', 'sequence_no'];

    protected $casts = [];
}
