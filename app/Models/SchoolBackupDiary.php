<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolBackupDiary extends Model
{
    protected $table = 'b0384_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'closed_flag', 'cost_impact', 'next_step', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
