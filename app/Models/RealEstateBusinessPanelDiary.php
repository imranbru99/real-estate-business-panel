<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateBusinessPanelDiary extends Model
{
    protected $table = 'b0450_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'minutes_spent', 'public_flag', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
