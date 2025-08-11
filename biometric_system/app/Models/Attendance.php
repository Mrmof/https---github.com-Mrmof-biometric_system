<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    // use HasFactory;
    protected $table = 'attendances';
    protected $fillable = [
        'user_id',
        'course_id',
        'date',
        'attendance_time',
        'class_id'
    ];

   
}
