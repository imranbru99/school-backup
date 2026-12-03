<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolBackupRecord extends Model
{
    protected $table = 'b0384_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'reference_code', 'owner_name', 'source_name'];

    protected $casts = ['session_on' => 'date'];
}
