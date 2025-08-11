<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LecturerCoursesModel extends Model
{
    protected $table = 'lecturercourses';

    protected $fillable = [
        'lecturer_id',
        'course_id',
    ];


   
}
