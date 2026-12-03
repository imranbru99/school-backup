<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolBackupParty extends Model
{
    protected $table = 'b0384_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'active_student', 'priority_band', 'channel_name'];

    protected $casts = ['active_student' => 'boolean'];
}
