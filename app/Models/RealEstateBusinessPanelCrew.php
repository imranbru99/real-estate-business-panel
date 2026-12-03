<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateBusinessPanelCrew extends Model
{
    protected $table = 'b0450_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'hourly_rate', 'hired_on', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
