<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartmentModel extends Model
{
    protected $table = 'department'; // Specify the table name if it's not the plural form of the model name
    // protected $fillable = ['department', 'program', 'program_code', 'level']; // Specify the fillable attributes

   protected $fillable = ['department', 'program', 'program_code']; // Specify the fillable attributes
}
