<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolBackupCrew extends Model
{
    protected $table = 'b0384_crew';

    protected $fillable = ['station_name', 'review_on', 'overtime_ok', 'crew_note', 'hourly_rate', 'hours_week'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
