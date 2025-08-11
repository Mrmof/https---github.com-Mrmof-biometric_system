<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LecturerAttendanceModel extends Model
{
    protected $table = 'lecturer_attendance';
    protected $fillable = ['lecturer_id', 'course_id', 'start_time', 'duration'];
}
